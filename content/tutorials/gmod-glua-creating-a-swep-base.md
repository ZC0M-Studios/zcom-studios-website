---
title: "Garry's Mod GLua: Creating a SWEP Base"
date: 2026-07-17
tags: [gmod, glua, lua, tutorial, swep]
excerpt: Build a reusable Throwable Weapon Base and a matching Projectile SENT Base in GLua — the foundation every child grenade, flare, or thrown gadget will inherit from.
draft: false
image: header.png
---

# Garry's Mod GLua: Creating a SWEP Base

A **SWEP** (Scripted WEaPon) is Garry's Mod's Lua entity for anything a player holds and uses. A **base SWEP** is a special kind of SWEP: it is never spawned directly. Instead, it holds all the shared machinery — deploy logic, ammo handling, the throw sequence — so that a dozen *child* weapons can inherit it and declare only what makes them different.

In this tutorial we build two reusable bases from scratch:

1. A **Throwable Weapon Base** (`zbase_throwable`) — the weapon in the player's hands. It handles pulling the pin, the wind-up, and releasing a projectile.
2. A **Projectile SENT Base** (`zbase_projectile`) — the scripted entity that actually flies through the world, ticks down a fuse, bounces, and detonates.

By the end you will have a working (but deliberately harmless) foundation. In the follow-up tutorial, *Inheritance and Child-Scripts*, we inherit these two bases to build a real Frag Grenade with almost no new code.

> This tutorial targets Garry's Mod's Lua 5.1 (LuaJIT) runtime. There is no `continue` keyword and no integer division — keep that in mind if you extend the examples.

---

## What we are building, and why a base

Imagine you want a frag grenade, a smoke grenade, a flashbang, and a molotov. Ninety percent of their code is identical: they all get thrown the same way, they all spawn a physics object, they all count down a fuse. Only the *detonation* differs.

Copy-pasting that ninety percent into four files is how weapon packs rot. The moment you fix a throw bug you have to fix it four times. A base solves this: write the shared behaviour **once**, then each grenade is a tiny file that sets a model, an ammo type, and an explosion.

The relationship looks like this:

```text
weapon_base            (GMod's built-in base)
  └── zbase_throwable   (OUR throwable base  — this tutorial)
        └── zgrenade    (a child grenade      — next tutorial)

base_anim              (GMod's built-in entity base)
  └── zbase_projectile  (OUR projectile base — this tutorial)
        └── zgrenade_projectile (a child projectile — next tutorial)
```

---

## Step 1 — The folder structure

Scripted weapons live in `lua/weapons/`. A base that will be inherited is best written as a **folder** with the three-realm layout, because it lets us keep server-only code (damage, spawning) out of the client entirely:

```text
addons/zcom_throwables/
└── lua/
    ├── weapons/
    │   └── zbase_throwable/
    │       ├── shared.lua     -- runs on BOTH realms (config + predicted logic)
    │       ├── init.lua       -- SERVER only
    │       └── cl_init.lua    -- CLIENT only
    └── entities/
        └── zbase_projectile/
            ├── shared.lua
            ├── init.lua
            └── cl_init.lua
```

The folder name — `zbase_throwable` — **is the class name**. That string is what children will put in `SWEP.Base`, so choose it carefully and prefix it (here `z...`) to avoid colliding with other addons.

> **Realm primer.** GMod runs Lua in two realms: the **server** (authoritative — health, damage, spawning entities) and the **client** (visuals — viewmodels, HUD, sounds you hear). `init.lua` is server, `cl_init.lua` is client, and `shared.lua` runs on both. Getting this split right is the single most common source of weapon bugs.

---

## Step 2 — The throwable base: `shared.lua`

`shared.lua` holds everything both realms need: the weapon's metadata, its tunable config, and the *predicted* logic (`PrimaryAttack`, `Think`) that runs identically on client and server so the game feels responsive.

```lua
-- lua/weapons/zbase_throwable/shared.lua

-- === Identity =============================================================
SWEP.Base        = "weapon_base"     -- inherit GMod's stock weapon base
SWEP.PrintName   = "Throwable Base"
SWEP.Author      = "ZCOM Studios"
SWEP.Purpose     = "Base class for thrown projectiles. Do not spawn directly."
SWEP.Category    = "ZCOM"

SWEP.Spawnable   = false             -- a BASE is never in the spawn menu
SWEP.AdminOnly   = false

-- === Models & hands =======================================================
SWEP.ViewModel   = "models/weapons/c_grenade.mdl"
SWEP.WorldModel  = "models/weapons/w_grenade.mdl"
SWEP.HoldType    = "grenade"
SWEP.UseHands    = true

-- === Ammo =================================================================
-- ClipSize -1 means "no magazine": we draw straight from the player's reserve
-- ammo pool. Children set Primary.Ammo to whatever ammo type they consume.
SWEP.Primary = {
    ClipSize    = -1,
    DefaultClip = -1,
    Automatic   = false,
    Ammo        = "grenade",
}

SWEP.Secondary = {
    ClipSize    = -1,
    DefaultClip = -1,
    Automatic   = false,
    Ammo        = "",
}

-- === Throw tuning (children may override any of these) ====================
SWEP.ThrowableClass = "zbase_projectile"  -- which SENT to spawn on release
SWEP.ThrowWindup    = 0.45                 -- seconds between pin-pull and release
SWEP.ThrowForce     = 900                  -- initial forward speed of the projectile
SWEP.ThrowDelay     = 1.0                  -- cooldown before the next throw
SWEP.PinSound       = "Weapon_SLAM.SatchelThrow"

-- === Networked state ======================================================
-- SetupDataTables is called automatically on both realms. Never name a
-- NetworkVar the same as a method you also hand-write, or the generated
-- Get/Set accessor will silently shadow your method.
function SWEP:SetupDataTables()
    self:NetworkVar("Bool",  0, "Throwing")     -- pin pulled, mid wind-up?
    self:NetworkVar("Float", 0, "ReleaseTime")  -- when the wind-up completes
end

-- === Lifecycle ============================================================
function SWEP:Initialize()
    self:SetHoldType(self.HoldType)
end

function SWEP:Deploy()
    self:SetThrowing(false)
    self:SendWeaponAnim(ACT_VM_DRAW)
    return true
end

function SWEP:Holster()
    -- Cancel a half-thrown grenade so it does not fire after a weapon switch.
    self:SetThrowing(false)
    return true
end

-- === Can we throw right now? =============================================
function SWEP:CanThrow()
    if self:GetThrowing() then return false end
    if CurTime() < self:GetNextPrimaryFire() then return false end
    return self:Ammo1() > 0        -- reserve ammo of Primary.Ammo type
end

-- === Pull the pin (predicted; runs on both realms) =======================
function SWEP:PrimaryAttack()
    if not self:CanThrow() then return end

    local owner = self:GetOwner()
    if not IsValid(owner) then return end

    self:SetThrowing(true)
    self:SetReleaseTime(CurTime() + self.ThrowWindup)
    self:SetNextPrimaryFire(CurTime() + self.ThrowDelay)

    self:SendWeaponAnim(ACT_VM_PULLPIN)
    owner:SetAnimation(PLAYER_ATTACK1)
    self:EmitSound(self.PinSound)
end

-- Throwables have no alt-fire by default. Children can override this.
function SWEP:SecondaryAttack()
end

-- === Release the projectile once the wind-up finishes ====================
function SWEP:Think()
    if not self:GetThrowing() then return end
    if CurTime() < self:GetReleaseTime() then return end

    self:SetThrowing(false)

    -- Spawning entities is a SERVER responsibility. The client already
    -- played the animation; it must not create a second, ghost grenade.
    if SERVER then
        self:ReleaseThrowable()
    end
end
```

A few teaching points on this file:

- **`Spawnable = false`.** This keeps the base out of the Q spawn menu. Only children flip it to `true`.
- **`Primary` is a full table.** Because of how GMod's weapon loader works (covered in the next tutorial), a child that overrides `Primary` **replaces it wholesale** — so we declare every field the base reads (`ClipSize`, `DefaultClip`, `Ammo`) rather than assuming they will be inherited piecemeal.
- **`Think` is the release trigger.** `PrimaryAttack` only *arms* the throw and starts a networked timer; `Think` — which runs every frame — watches the clock and releases. This is a clean, prediction-safe pattern.
- **`ReleaseThrowable` is gated behind `if SERVER`.** The actual grenade entity is created once, on the server, and networked down to clients automatically.

---

## Step 3 — The throwable base: `init.lua` (server)

`init.lua` runs only on the server. Its first job is to tell the server to **send** the client files down to every connecting player (`AddCSLuaFile`), then include the shared code. After that it defines the one method that must never run on the client: spawning the projectile.

```lua
-- lua/weapons/zbase_throwable/init.lua

AddCSLuaFile("cl_init.lua")
AddCSLuaFile("shared.lua")
include("shared.lua")

-- Spawn the projectile SENT and hurl it. Server-only.
function SWEP:ReleaseThrowable()
    local owner = self:GetOwner()
    if not IsValid(owner) then return end

    -- Consume one unit of reserve ammo.
    owner:RemoveAmmo(1, self.Primary.Ammo)

    -- Which entity do we throw? Children answer via SWEP.ThrowableClass.
    local class = self.ThrowableClass
    local nade  = ents.Create(class)
    if not IsValid(nade) then
        -- Class not registered — fail loudly but do not crash the server.
        ErrorNoHalt("[zbase_throwable] Unknown throwable class: " .. tostring(class) .. "\n")
        return
    end

    local ang = owner:EyeAngles()
    local src = owner:EyePos() + ang:Forward() * 16

    nade:SetPos(src)
    nade:SetAngles(ang)
    nade:SetOwner(owner)
    nade.Thrower = owner              -- remember who to credit for the damage

    -- Let the weapon configure the projectile BEFORE it spawns, so the
    -- entity's Initialize() sees the right fuse time, damage, etc.
    self:OnThrow(nade)

    nade:Spawn()
    nade:Activate()

    -- Give it velocity. Inheriting the thrower's own velocity makes throws
    -- from a moving player feel natural.
    local phys = nade:GetPhysicsObject()
    if IsValid(phys) then
        phys:SetVelocity(ang:Forward() * self.ThrowForce + owner:GetVelocity())
        phys:AddAngleVelocity(VectorRand() * 200)   -- a little tumble
    end

    -- If that was the player's last one, take the empty weapon away.
    if self:Ammo1() <= 0 then
        owner:StripWeapon(self:GetClass())
    end
end

-- === Override hook ========================================================
-- Called on the fresh projectile just before it spawns. The base does
-- nothing; children fill this in to set fuse time, blast radius, etc.
function SWEP:OnThrow(nade)
end
```

The key idea here is **`OnThrow(nade)`** — an empty *hook*. The base defines it so the code never errors, but it is designed to be replaced. A child grenade will override `OnThrow` to stamp its fuse time and damage onto the entity. This is how a base offers extension points without knowing anything about its future children.

Note also the order: we call `self:OnThrow(nade)` **before** `nade:Spawn()`. That matters — the projectile reads its fuse in `Initialize`, which runs *during* `Spawn()`. Configure first, spawn second.

---

## Step 4 — The throwable base: `cl_init.lua` (client)

The client file is tiny. It includes the shared code (so the client knows the weapon's methods for prediction) and adds a bare-bones HUD showing how many throwables remain.

```lua
-- lua/weapons/zbase_throwable/cl_init.lua

include("shared.lua")

-- A minimal ammo readout. Children can override DrawHUD for something fancier.
function SWEP:DrawHUD()
    local owner = self:GetOwner()
    if not IsValid(owner) then return end

    local count = self:Ammo1()
    draw.SimpleText("THROWABLES: " .. count, "DermaLarge",
        ScrW() * 0.5, ScrH() - 80,
        Color(255, 220, 120), TEXT_ALIGN_CENTER, TEXT_ALIGN_CENTER)
end
```

That is the entire weapon. Deploy, arm, wind-up, release, HUD — all inheritable. Now for the thing it throws.

---

## Step 5 — The projectile base: `shared.lua`

The projectile is a **SENT** (Scripted ENTiTy), not a weapon. Its shared file declares the entity type and its tunable config.

```lua
-- lua/entities/zbase_projectile/shared.lua

ENT.Type      = "anim"          -- a client/server animated entity
ENT.Base      = "base_anim"     -- inherit GMod's stock entity base
ENT.PrintName = "Throwable Projectile Base"
ENT.Author    = "ZCOM Studios"
ENT.Spawnable = false           -- a BASE is never spawned by hand
ENT.AdminOnly = false

-- === Config (children override) ==========================================
ENT.Model            = "models/Items/grenadeAmmo.mdl"
ENT.FuseTime         = 3           -- seconds from spawn to detonation
ENT.DetonateOnImpact = false       -- true = blow up on first hard contact
ENT.BounceSound      = "Weapon_Grenade.HL1_Bounce"

-- The moment of detonation is networked so the client could, if it wanted,
-- draw a countdown. NetworkVar accessors are generated on both realms.
function ENT:SetupDataTables()
    self:NetworkVar("Float", 0, "DetonateTime")
end
```

`ENT.Type = "anim"` with `ENT.Base = "base_anim"` is the standard recipe for a physical, drawable, networked entity — exactly what a thrown object needs.

---

## Step 6 — The projectile base: `init.lua` (server)

This is where the projectile lives: physics, the fuse tick, bouncing, and the detonation pipeline. Note how it mirrors the throwable base's pattern — real work in overridable hooks (`OnImpact`, `OnExplode`) with harmless defaults.

```lua
-- lua/entities/zbase_projectile/init.lua

AddCSLuaFile("cl_init.lua")
AddCSLuaFile("shared.lua")
include("shared.lua")

function ENT:Initialize()
    self:SetModel(self.Model)
    self:PhysicsInit(SOLID_VPHYSICS)
    self:SetMoveType(MOVETYPE_VPHYSICS)
    self:SetSolid(SOLID_VPHYSICS)

    local phys = self:GetPhysicsObject()
    if IsValid(phys) then
        phys:Wake()
    end

    -- Arm the fuse. FuseTime may have been overridden by the thrower's
    -- OnThrow hook before this ran.
    self:SetDetonateTime(CurTime() + (self.FuseTime or 3))

    self:OnDeployed()   -- overridable: attach a trail, start a beep, etc.
end

function ENT:Think()
    if self:GetDetonateTime() > 0 and CurTime() >= self:GetDetonateTime() then
        self:Detonate()
        return
    end

    self:NextThink(CurTime())
    return true         -- required so Think keeps being called on anim SENTs
end

-- Physics contact: play a bounce sound, and optionally detonate on impact.
function ENT:PhysicsCollide(data, phys)
    if data.Speed > 80 and data.DeltaTime > 0.1 then
        self:EmitSound(self.BounceSound)
    end

    self:OnImpact(data, phys)   -- overridable

    if self.DetonateOnImpact then
        self:Detonate()
    end
end

-- The detonation pipeline. Guarded so it can only ever fire once.
function ENT:Detonate()
    if self.Detonated then return end
    self.Detonated = true

    self:OnExplode()            -- overridable: children put the real boom here

    SafeRemoveEntity(self)
end

-- === Override hooks (harmless defaults) ==================================
function ENT:OnDeployed() end
function ENT:OnImpact(data, phys) end

function ENT:OnExplode()
    -- The bare base has no damage. It emits a small, safe puff so that a
    -- projectile with no child override is still visibly "doing something"
    -- when you test it.
    local fx = EffectData()
    fx:SetOrigin(self:GetPos())
    util.Effect("cball_explode", fx)
end
```

Three patterns worth internalising:

- **The `Detonated` guard.** `Detonate` can be reached two ways — the fuse *and* an impact. A boolean guard makes the method idempotent so a grenade never double-explodes.
- **`OnExplode` is the extension point.** The base's version is a harmless puff. Every interesting grenade in the next tutorial is essentially "inherit this base, override `OnExplode` with a real blast."
- **`Think` must `return true` and call `NextThink`.** On `anim` SENTs, forgetting either one silently stops the fuse from ever ticking.

---

## Step 7 — The projectile base: `cl_init.lua` (client)

The client only needs to draw the model.

```lua
-- lua/entities/zbase_projectile/cl_init.lua

include("shared.lua")

function ENT:Initialize()
    self:SetModel(self.Model)
end

function ENT:Draw()
    self:DrawModel()
end
```

---

## Step 8 — Testing the base in isolation

Because a base is not spawnable, you cannot pull it out of the spawn menu — that is by design. To sanity-check it before writing any children, register a throwaway test child in the console-loadable way, or temporarily flip `SWEP.Spawnable = true` and `ENT.Spawnable = true`, restart the map, and:

1. Open the spawn menu (**Q**) and give yourself the throwable.
2. `give` yourself its ammo: type `giveammo grenade 5` in the console (or use a spawn-menu ammo entity for the `grenade` pool).
3. Left-click. You should see the pin-pull animation, hear the throw sound, and watch a grenade model arc out and — three seconds later — puff harmlessly.

If the grenade arcs but never puffs, your `Think` is missing `return true`. If left-click does nothing, check that you actually have reserve ammo (`self:Ammo1()` must be greater than zero). **Remember to set `Spawnable` back to `false`** on both bases when you are done — a base should never ship as spawnable.

---

## What you have, and what's next

You now own two clean, reusable foundations:

- **`zbase_throwable`** — arms, winds up, and releases *any* projectile class, with `OnThrow(nade)` as the per-weapon configuration hook.
- **`zbase_projectile`** — flies, bounces, fuses, and detonates, with `OnExplode()` as the per-grenade payload hook.

Neither one does anything harmful yet. That is the whole point of a base: it is the ninety percent that never changes. In the next tutorial, **Garry's Mod GLua: Inheritance and Child-Scripts**, we write a real Frag Grenade and its projectile as two tiny files that inherit everything here and override only the parts that make a frag grenade a frag grenade — the model, the ammo, and the explosion.
