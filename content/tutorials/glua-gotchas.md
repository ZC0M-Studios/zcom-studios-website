---
title: Seven GLua Gotchas That Bite Every Garry's Mod Developer
date: 2026-08-04
tags: [tutorials, gmod, glua, lua]
excerpt: Garry's Mod Lua looks friendly until a colon, a nil, or a realm split eats your afternoon. Seven traps — with the exact error messages they produce and the patterns that avoid them.
---

GLua is Lua 5.1 (LuaJIT) with Garry's Mod extensions bolted on, and most of
its traps live exactly in the seams: between dot and colon, between client
and server, between "looks like a table" and "is secretly userdata". Here
are seven that account for a disproportionate share of broken addons, each
with the symptom you'll actually see in console.

## 1. A colon method reference without a call is a syntax error

`obj:Method(...)` is sugar for `obj.Method(obj, ...)` — the colon only
exists as part of a *call*. Writing `obj:Method` bare, say to check the
method exists, doesn't return the function; it fails at **parse time**:

```lua
-- ✗ syntax error: "function arguments expected"
self:SetEyeTarget( ent:EyePos and ent:EyePos() or pos )

-- ✓ dot to REFERENCE the function, colon to CALL it
self:SetEyeTarget( ent.EyePos and ent:EyePos() or pos )
```

Rule of thumb: dot when you're treating the method as a value (existence
checks, storing callbacks), colon only when you're invoking it.

## 2. Everything is global unless you say local

Forget `local` and your variable silently lands in `_G`, shared with every
other addon on the server. Two addons using a global `timer` or `count`
variable will overwrite each other in ways that only reproduce with both
installed:

```lua
-- ✗ leaks a global named "dist" — and shadows anyone else's
dist = ply:GetPos():Distance( target:GetPos() )

-- ✓
local dist = ply:GetPos():Distance( target:GetPos() )
```

Make `local` the default keystroke. The only things that should be global
are your addon's single namespace table (`MyAddon = MyAddon or {}`) and
what the gamemode API requires.

## 3. type() lies about Vectors, Angles and Colors

GMod's metatypes don't report as `"table"` or behave like plain tables.
`type(Vector(1,0,0))` returns `"Vector"`, entities are `"Entity"` userdata,
and a Color is a table that plain type-checking can't distinguish. Use the
engine's predicates:

```lua
-- ✗ never true for a Vector
if type( v ) == "table" then ... end

-- ✓
if isvector( v )  then ... end
if isangle( v )   then ... end
if IsColor( v )   then ... end
if IsValid( ent ) then ... end   -- also rejects NULL entities
```

`IsValid` deserves special respect: entities can be removed between the
frame you stored them and the frame you use them, and calling a method on
a removed entity throws. Guard every stored entity reference.

## 4. The and/or "ternary" breaks on false and nil

The classic Lua idiom `cond and a or b` returns `b` whenever `a` is false
or nil — which is sometimes exactly the bug. A subtler version bites with
optional string fields:

```lua
-- ✗ if ViewModel is nil: nil ~= "" is TRUE, so mdl = nil, not the fallback
local mdl = t.ViewModel ~= "" and t.ViewModel or t.WorldModel

-- ✓ guard the nil and the empty string
local mdl = ( t.ViewModel and t.ViewModel ~= "" ) and t.ViewModel or t.WorldModel
```

Whenever the middle operand of `and`-`or` can legitimately be `false` or
`nil`, write a real `if` statement instead.

## 5. Closures capture locals that exist at that line — not later ones

Lua resolves names when the function is *compiled*. Reference a helper
above the line where it's declared `local`, and your closure quietly
compiles a lookup of the (nil) **global** instead:

```lua
-- ✗ "attempt to call a nil value (global 'Refresh')"
button.DoClick = function() Refresh() end
local function Refresh() ... end          -- declared too late

-- ✓ forward-declare the slot, assign later
local Refresh                              -- closure will capture THIS slot
button.DoClick = function() Refresh() end
Refresh = function() ... end               -- note: NOT "local function" here
```

The second subtlety: after a forward declaration, assign with
`Refresh = function()` — writing `local function Refresh()` again creates a
*new* slot, and the closure keeps pointing at the old, forever-nil one.

## 6. Shared files run twice — once per realm

Anything in `shared.lua` (and most SWEP/entity code) executes on both the
server and every client, as two separate Lua states that share nothing but
networked values. The classic failure: changing weapon state in a
client-only code path, watching the HUD update, and wondering why the gun
still behaves the old way — the server never heard about it, and the
server wins. State that gameplay depends on must live server-side and
replicate down (`SetNWInt`, network vars, net messages); the client's copy
is a *view*, not the truth.

Related trap: registration-type calls (`SetupDataTables`, network strings)
must be identical in both realms. Defining them in a server-only file
gives you two states with different ideas of the same entity — the
desyncs this causes look supernatural until you know to check for it.

## 7. # and ipairs stop at the first nil

Lua arrays are just tables with integer keys, and the length operator is
only defined for tables *without holes*. Set an element to nil in the
middle and `#t`, `ipairs`, and anything that relies on them (like
`table.insert(t, v)` appending at `#t + 1`) become unreliable:

```lua
local t = { "a", "b", "c" }
t[2] = nil
print( #t )          -- may print 1 or 3 — both are "correct"
```

If entries can be removed, either compact the array when you remove
(`table.remove`), iterate with `pairs` and an explicit counter, or use
`table.Count(t)` when you just need the size. Never mutate an array while
`ipairs`-ing forward over it — iterate backwards for removals.

## Bonus: GLua-only syntax doesn't travel

GLua adds C-style operators (`&&`, `||`, `!=`, `!`) and other conveniences
on top of Lua 5.1. They work in-game, but the moment your file meets
standard Lua tooling — linters, formatters, test runners, another Lua
host — they're parse errors. If your code might ever run outside GMod,
stick to the portable spellings (`and`, `or`, `~=`, `not`); your future
self doing CI will thank you.

---

Ready to build something with these traps defused? Continue with
[Creating a SWEP Base](item.php?type=tutorials&slug=gmod-glua-creating-a-swep-base)
and its follow-up on
[inheritance and child scripts](item.php?type=tutorials&slug=gmod-glua-inheritance-and-child-scripts),
or read the dev-log on
[building a realistic grenade SWEP](item.php?type=blog&slug=gmod-grenade-swep).
Everything GMod-related on this site collects under the
[gmod tag](tag.php?tag=gmod).
