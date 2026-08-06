---
title: "Garry's Mod GLua: Inheritance and Child-Scripts"
date: 2026-07-18
tags: [gmod, glua, lua, tutorial, swep, inheritance]
excerpt: Inherit the Throwable and Projectile bases to build a real Frag Grenade — a child SWEP and a child SENT — in a few dozen lines, and learn the inheritance gotchas that bite every GMod developer.
draft: false
---

# Garry's Mod GLua: Inheritance and Child-Scripts

In the previous tutorial, *Creating a SWEP Base*, we built two foundations: `zbase_throwable` (the weapon) and `zbase_projectile` (the thing it throws). Both are deliberately inert — they contain the shared ninety percent and nothing else.

Now we cash in. This tutorial builds a working **Frag Grenade** as two small *child-scripts*:

1. **`zgrenade`** — a child SWEP that inherits `zbase_throwable`.
2. **`zgrenade_projectile`** — a child SENT that inherits `zbase_projectile`.

Along the way we cover the inheritance mechanics — `SWEP.Base`, `table.Inherit`, and `baseclass.Get` — and the three gotchas that catch nearly everyone the first time.

> Prerequisite: you have the two bases from the previous tutorial installed and loading without errors.

---

## How GMod inheritance actually works

When you write `SWEP.Base = "zbase_throwable"`, the weapon loader does roughly this when it registers your weapon:

```lua
-- Simplified from GMod's internals:
SWEP = {}
SWEP.Primary   = {}          -- the loader pre-creates these empty
SWEP.Secondary = {}
-- ... your file runs here, filling in SWEP ...
table.Inherit(SWEP, weapons.GetStored(SWEP.Base))   -- copy base fields you didn't set
```

`table.Inherit` is shallow. It copies every key from the base that your table does **not already have**, and sets `SWEP.BaseClass` to point at the base. Two consequences fall directly out of that one sentence, and they are the source of most inheritance bugs.

### Gotcha 1 — Overriding a config *table* replaces it wholesale

Because the loader pre-creates an **empty** `SWEP.Primary = {}` for your child, `table.Inherit` sees that the child *already has* a `Primary` key and therefore **does not copy the base's `Primary` at all**. Any field you leave out is simply gone — not inherited, `nil`.

```lua
-- Base declares:
SWEP.Primary = { ClipSize = -1, DefaultClip = -1, Automatic = false, Ammo = "grenade" }

-- Child writes ONLY this:
SWEP.Primary.Ammo = "grenade_frag"
-- Result: Primary = { Ammo = "grenade_frag" }
--         ClipSize, DefaultClip, Automatic are now nil!  Arithmetic on them crashes.
```

**Rule:** when a child touches a config sub-table (`Primary`, `Secondary`, or any table field the base reads), declare **every** field that table needs — treat it as a full replacement, not a patch.

### Gotcha 2 — Call a parent method by its explicit name, never `self.BaseClass`

To *extend* a base method (run the parent's version, then add to it), resolve the parent explicitly:

```lua
local BASE = baseclass.Get("zbase_throwable")   -- resolve once, at file load

function SWEP:Initialize()
    BASE.Initialize(self)     -- run the base's Initialize on this instance
    -- ...then our extra setup...
end
```

Do **not** use `self.BaseClass.Initialize(self)`. `self.BaseClass` resolves to the *instance's direct base*, regardless of which class's method is currently running. With two or more levels of inheritance this makes a method call itself forever — a stack overflow that **hard-crashes the game** with no Lua error. Always use `baseclass.Get("<explicit_parent_class>")`.

> You only need this for *upward* calls. Ordinary method calls like `self:OnThrow()` dispatch dynamically on `self`, so a base method automatically calls the child's override — that direction just works.

### Gotcha 3 — `SetupDataTables` and methods must live in a shared realm

If you define `SetupDataTables` (or any predicted method) in `init.lua` only, the networked accessors exist on the server but not the client, and prediction desyncs. Keep shared logic in `shared.lua`. Our bases already do this; children inherit it for free.

---

## Step 1 — The child grenade SWEP: `zgrenade`

A child weapon can be a **single file** — it needs only to declare what differs. Create `lua/weapons/zgrenade.lua` (single-file weapons are auto-sent to clients, so no `AddCSLuaFile` boilerplate is needed):

```lua
-- lua/weapons/zgrenade.lua

SWEP.Base      = "zbase_throwable"   -- inherit EVERYTHING from our base
SWEP.PrintName = "Frag Grenade"
SWEP.Author    = "ZCOM Studios"
SWEP.Category  = "ZCOM Throwables"

SWEP.Spawnable = true                -- children ARE spawnable
SWEP.AdminOnly = false

-- Models specific to this grenade.
SWEP.ViewModel  = "models/weapons/c_grenade.mdl"
SWEP.WorldModel = "models/weapons/w_grenade.mdl"

-- Full Primary table (Gotcha 1 — declare every field, this REPLACES the base's).
SWEP.Primary = {
    ClipSize    = -1,
    DefaultClip = -1,
    Automatic   = false,
    Ammo        = "grenade",
}

-- Which projectile this weapon throws, and how hard.
SWEP.ThrowableClass = "zgrenade_projectile"
SWEP.ThrowForce     = 1000
SWEP.ThrowWindup    = 0.4

-- === The one behaviour we actually customise ============================
-- Stamp this grenade's fuse and blast onto the fresh projectile, BEFORE it
-- spawns. The base's ReleaseThrowable() calls this hook for us.
function SWEP:OnThrow(nade)
    nade.FuseTime    = 3
    nade.BlastDamage = 120
    nade.BlastRadius = 300
end
```

That is a complete, working weapon. Everything else — deploy, wind-up, release, the HUD, ammo handling — comes from `zbase_throwable`. The only new lines are the identity, the model, the projectile class, and the four-line `OnThrow` hook.

Because `zgrenade` never defines `Initialize`, `PrimaryAttack`, or `Think`, those calls fall through the `BaseClass` chain to the base — and the base's `Think` calls `self:ReleaseThrowable()`, which calls `self:OnThrow(nade)`, which dispatches to **this** file's override. That is inheritance doing exactly what we designed it to.

---

## Step 2 — The child grenade projectile: `zgrenade_projectile`

Create `lua/entities/zgrenade_projectile.lua`. A single-file SENT runs on both realms, so we guard the damage-dealing code with `if SERVER`.

```lua
-- lua/entities/zgrenade_projectile.lua

ENT.Type      = "anim"
ENT.Base      = "zbase_projectile"   -- inherit our projectile base
ENT.PrintName = "Frag Grenade Projectile"
ENT.Author    = "ZCOM Studios"
ENT.Spawnable = false                -- spawned by the weapon, not by hand

-- Override just the model; fuse/damage are stamped by the weapon's OnThrow.
ENT.Model = "models/weapons/w_grenade.mdl"

-- Sensible defaults in case something spawns us without an OnThrow stamp.
ENT.FuseTime    = 3
ENT.BlastDamage = 100
ENT.BlastRadius = 250
ENT.ExplodeSound = "BaseGrenade.Explode"

-- === The real explosion =================================================
-- The base's OnExplode is a harmless puff. We replace it with damage,
-- an explosion effect, and a sound. Detonate() (in the base) calls this,
-- and Detonate only ever runs on the server.
function ENT:OnExplode()
    if not SERVER then return end

    local pos = self:GetPos()

    -- Radius damage, credited to whoever threw us.
    util.BlastDamage(self, self.Thrower or self, pos, self.BlastRadius, self.BlastDamage)

    -- Visual + audio.
    local fx = EffectData()
    fx:SetOrigin(pos)
    util.Effect("Explosion", fx)
    self:EmitSound(self.ExplodeSound)
end
```

Notice what is **not** here: no `Initialize`, no `Think`, no `PhysicsCollide`, no fuse logic. All of it is inherited from `zbase_projectile`. We overrode a single method — `OnExplode` — and swapped a harmless puff for a real frag blast. That is the entire difference between "a physics object with a fuse" and "a frag grenade."

> **Why guard with `if SERVER`?** A single-file SENT executes on both realms, so this file *defines* `OnExplode` on the client too. It is never *called* there — `Detonate` is server-only — but guarding makes the intent explicit and protects you if a future edit ever calls it clientside. `util.BlastDamage` is a server-only function; calling it clientside would error.

---

## Step 3 — Register the ammo type (optional but recommended)

Our grenade draws from the `grenade` reserve ammo pool. `grenade` is a built-in HL2 ammo type, so it already exists — the player just needs some. If you want a **custom** ammo pool instead (say `grenade_frag`), register it once, shared:

```lua
-- lua/autorun/zcom_ammo.lua
game.AddAmmoType({
    name = "grenade_frag",
})
```

Then point the weapon's `Primary.Ammo` and its `RemoveAmmo`/`Ammo1` calls at `"grenade_frag"`. For this tutorial we stick with the stock `grenade` pool to keep things simple.

---

## Step 4 — Test the whole chain

Restart the map so the new files load, then:

1. Press **Q**, find **ZCOM Throwables → Frag Grenade**, and equip it.
2. Give yourself ammo — `giveammo grenade 5` in the console, or spawn a grenade ammo crate.
3. Left-click. The pin-pull plays, a grenade arcs out, bounces with a clunk, and after three seconds detonates with a real explosion that damages nearby props and NPCs.

If it throws but only *puffs* instead of exploding, your child's `OnExplode` is not being reached — check `ENT.Base` is exactly `"zbase_projectile"` and that the class name in the file path matches `SWEP.ThrowableClass`. If left-click throws nothing, you are out of reserve ammo, or `Primary.Ammo` on the weapon does not match the pool you filled.

---

## Building a second grenade in sixty seconds

The real payoff of a base shows up on the *second* child. Here is a complete **Impact Grenade** that detonates on contact instead of on a fuse — two files, barely any code:

```lua
-- lua/weapons/zgrenade_impact.lua
SWEP.Base           = "zbase_throwable"
SWEP.PrintName      = "Impact Grenade"
SWEP.Category       = "ZCOM Throwables"
SWEP.Spawnable      = true
SWEP.ViewModel      = "models/weapons/c_grenade.mdl"
SWEP.WorldModel     = "models/weapons/w_grenade.mdl"
SWEP.Primary        = { ClipSize = -1, DefaultClip = -1, Automatic = false, Ammo = "grenade" }
SWEP.ThrowableClass = "zgrenade_impact_projectile"
SWEP.ThrowForce     = 1400          -- thrown harder — it's a direct-hit weapon

function SWEP:OnThrow(nade)
    nade.BlastDamage = 90
    nade.BlastRadius = 200
end
```

```lua
-- lua/entities/zgrenade_impact_projectile.lua
ENT.Type             = "anim"
ENT.Base             = "zgrenade_projectile"   -- inherit the FRAG child's explosion!
ENT.PrintName        = "Impact Grenade Projectile"
ENT.Spawnable        = false
ENT.Model            = "models/weapons/w_grenade.mdl"
ENT.DetonateOnImpact = true                    -- the only real change
```

The impact projectile inherits from `zgrenade_projectile` — which already inherits `zbase_projectile`. It reuses the frag's `OnExplode` verbatim and flips a single flag, `DetonateOnImpact`, that the *grandparent* base already checks in `PhysicsCollide`. Three levels of inheritance, and the new grenade is essentially one meaningful line.

That is the whole argument for bases and child-scripts: the shared behaviour is written once, and each new variant is a short, readable file that says only what makes it special.

---

## Recap

- **`SWEP.Base` / `ENT.Base`** point a child at its parent; `table.Inherit` copies down every field the child did not set.
- **Config tables are replaced wholesale** — when a child overrides `Primary`, it must declare every field (Gotcha 1).
- **Extend parent methods with `baseclass.Get("<parent>")`**, never `self.BaseClass`, which recurses and hard-crashes at two-plus levels (Gotcha 2).
- **Keep predicted/shared methods in a shared realm** so client and server agree (Gotcha 3).
- **Override only what differs.** Our frag grenade changed a model, an ammo type, and one method (`OnExplode`); our impact grenade changed one flag.

Two bases, two tiny children, and you have a grenade family that is trivial to grow. Add a smoke grenade by overriding `OnExplode` to spawn a particle system; add a flashbang by overriding it to fire a screen-blind effect. The base never changes — that is what makes it a base.
