---
title: Garry's Mod Development: Creating a Realistic Grenade SWEP
date: 2026-08-04
tags: [gmod, glua, dev-log]
excerpt: Dev-log from building a cookable grenade weapon in GLua — the cook timer, the throw, the fuse, and the three traps (prediction, timers, in-hand models) that make grenades harder than guns.
image: header.jpg
---

Grenades look like the easy weapon to script — no accuracy model, no
recoil, one projectile. In practice they're harder than rifles, because
everything about them is *stateful*: a cook timer that spans several
seconds, a projectile that outlives the weapon, and an in-hand model that
isn't how SWEPs normally render. Dev-log from building ours.

## The cook mechanic

A realistic grenade doesn't fire on click — the pin comes out on press,
and the throw happens on *release*, with the fuse burning the whole time.
That maps naturally onto GMod's input API: start the cook in
`PrimaryAttack`, watch for release in `Think`:

```lua
SWEP.FuseSeconds  = 4
SWEP.ThrowForce   = 1200

function SWEP:PrimaryAttack()
    if self:GetNWFloat( "CookStart", 0 ) > 0 then return end
    self:SetNWFloat( "CookStart", CurTime() )
    self:EmitSound( "weapons/pinpull.wav" )
end

function SWEP:Think()
    local owner = self:GetOwner()
    if not IsValid( owner ) then return end

    local cookStart = self:GetNWFloat( "CookStart", 0 )
    if cookStart == 0 then return end

    local cooked = CurTime() - cookStart
    if cooked >= self.FuseSeconds then
        self:Detonate( owner:GetShootPos() )        -- held too long: your problem now
    elseif not owner:KeyDown( IN_ATTACK ) then
        self:Throw( self.FuseSeconds - cooked )     -- remaining fuse travels with it
    end
end
```

Two deliberate choices here. The cook start is stored as a **networked
timestamp**, not a client variable — more on why below. And the fuse is
checked against `CurTime()` in `Think` rather than scheduled with
`timer.Create`: named timers collide the moment two grenades are in
flight, survive weapon holstering in confusing ways, and are generally the
wrong tool for gameplay state. A timestamp compared every tick cannot
desync from itself.

## The throw

The projectile is its own entity — the weapon just births it with the
right velocity. Spawning entities is server-only, so the guard matters:

```lua
function SWEP:Throw( fuseLeft )
    self:SetNWFloat( "CookStart", 0 )

    if SERVER then
        local owner = self:GetOwner()
        local nade  = ents.Create( "zc_grenade_projectile" )
        nade:SetPos( owner:GetShootPos() + owner:GetAimVector() * 16 )
        nade:SetOwner( owner )
        nade:Spawn()
        nade.ExplodeAt = CurTime() + fuseLeft

        local phys = nade:GetPhysicsObject()
        if IsValid( phys ) then
            -- aim vector plus a touch of up-arc reads as a real throw
            local dir = ( owner:GetAimVector() + Vector( 0, 0, 0.1 ) ):GetNormalized()
            phys:SetVelocity( dir * self.ThrowForce + owner:GetVelocity() )
            phys:AddAngleVelocity( VectorRand() * 200 )
        end
    end

    self:SendWeaponAnim( ACT_VM_THROW )
end
```

Small details that sell it: adding the *owner's* velocity so throwing
while sprinting behaves like physics instead of like Quake, and a random
angular velocity so the grenade tumbles.

The projectile itself is a dozen lines — physics prop model, and a `Think`
that compares `CurTime()` against `ExplodeAt`, then calls
`util.BlastDamage`, spawns an explosion effect, and removes itself. Same
timestamp pattern as the cook.

## Trap 1: prediction

SWEP code runs on **both** client and server — that's how firing feels
instant online. The bug that eats grenade scripts: track the cook in a
plain `self.CookStart` variable, and the client and server each keep their
own copy. They disagree by your ping; the server's opinion wins; your
carefully-cooked three-second grenade explodes at a time the client never
saw. Storing the timestamp with `SetNWFloat` gives both realms the same
clock, and the HUD cook bar can trust what it draws.

## Trap 2: the fuse must survive the throw

Cook for two seconds and the thrown grenade should explode two seconds
after leaving your hand — which is why `Throw` passes the *remaining* fuse
into the projectile rather than letting the projectile start a fresh
four-second count. Missing this is instantly felt in playtests: cooking
becomes pointless, and cooking is the entire skill expression of the
weapon.

## Trap 3: the in-hand model

Grenades hold their projectile in view, which standard viewmodels don't
do. The workable pattern is SWEP Construction Kit-style client models: a
`VElements` table positions the grenade model on the viewmodel, and each
grenade variant overrides just the model path and offset while sharing one
template. The subtlety — worth its own post — is that the shared template
is patched **per weapon instance at runtime**, so tooling that reads the
class table sees the base template, not what's actually rendered. If you
build an editor or exporter around these tables, replicate the runtime
merge or you'll be editing a mirage.

## Takeaways

- Cook/fuse state = networked timestamps checked in `Think`. No named timers, no client-only variables.
- Spawn and steer the projectile server-side; let networking replicate it.
- Pass remaining fuse to the projectile — cooking must matter.
- Inherit owner momentum and add tumble; feel is in the details.

More GMod content is collected under the [gmod tag](tag.php?tag=gmod) —
start with [Seven GLua Gotchas](item.php?type=tutorials&slug=glua-gotchas),
which covers the language-level traps this post stepped around.
