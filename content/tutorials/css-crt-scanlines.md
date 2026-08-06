---
title: A CRT Scanline Effect in Pure CSS (No Images)
date: 2026-08-04
tags: [tutorials, css, design, ui]
excerpt: Scanlines, vignette, flicker and chromatic aberration — the whole retro-terminal look from a few gradients and one overlay element, with zero image assets.
---

The fastest way to make an interface feel like a physical machine is to
pretend it's being displayed on one. A CRT overlay — scanlines, a soft
vignette, a hint of flicker — turns a flat dark page into a terminal
someone is sitting in front of. The entire effect is a few CSS gradients.
No PNG textures, no canvas, no libraries.

## The scanline layer

Real CRTs draw the image in horizontal lines with visible gaps between
them. A `repeating-linear-gradient` reproduces this exactly — alternating
transparent and dark bands, a few pixels tall:

```css
.crt::after {
  content: "";
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 9999;
  background-image: repeating-linear-gradient(
    0deg,
    transparent,
    transparent 3px,
    rgba(0, 8, 16, 0.15) 3px,
    rgba(0, 8, 16, 0.15) 6px
  );
  opacity: 0.4;
}
```

Three details make this production-safe:

- `pointer-events: none` — the overlay must never eat clicks.
- `position: fixed; inset: 0` — it covers the viewport, including everything that scrolls under it.
- **Low opacity** — scanlines are seasoning. At full strength they halve your contrast and make body text miserable to read. Somewhere between 0.2 and 0.45 is the sweet spot.

Tint the dark band toward your background color (here a deep blue-black)
rather than pure black — it keeps the effect cohesive instead of gray.

## The vignette

CRT glass is curved, so the corners are always a little darker. One radial
gradient on a second overlay (or layered into the same one) does it:

```css
.crt::before {
  content: "";
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 9998;
  background: radial-gradient(
    ellipse at center,
    transparent 60%,
    rgba(0, 0, 0, 0.35) 100%
  );
}
```

This is the highest-value line in the whole effect. Even with scanlines
turned off, a subtle vignette makes a flat layout feel like it has physical
depth.

## Flicker — carefully

Phosphor flicker sells the illusion, but it's also the easiest way to ruin
it. Animate the overlay's opacity a tiny amount, slowly, and never animate
the gradient itself (that forces repaints; opacity stays on the compositor):

```css
.crt::after {
  animation: crt-flicker 4s infinite;
}

@keyframes crt-flicker {
  0%, 100% { opacity: 0.4;  }
  92%      { opacity: 0.4;  }
  93%      { opacity: 0.32; }
  94%      { opacity: 0.4;  }
  97%      { opacity: 0.36; }
}
```

Notice the flicker only happens in a narrow window of the cycle — a screen
that shudders constantly reads as broken, one that blinks occasionally
reads as alive. And as with any ambient motion, switch it off for users
who've asked for that:

```css
@media (prefers-reduced-motion: reduce) {
  .crt::after { animation: none; }
}
```

## Chromatic aberration for text

CRTs bleed color at the edges of bright shapes. Two offset text-shadows —
red pushed left, cyan pushed right — fake the RGB misconvergence:

```css
.crt-text {
  text-shadow:
    -1px 0 rgba(255, 0, 60, 0.35),
     1px 0 rgba(0, 229, 255, 0.35);
}
```

Keep the offset at 1px (2px at display sizes). This pairs beautifully with
a proper glow stack — see the companion tutorial,
[Neon Glow Text in Pure CSS](item.php?type=tutorials&slug=css-neon-glow-text),
for building that half of the look.

## Putting it together

Apply the class to `body` and the whole page is wearing the effect:

```html
<body class="crt">
  <!-- your interface -->
</body>
```

Because both overlays are `position: fixed` pseudo-elements with
`pointer-events: none`, they cost nothing in layout and can be toggled by
adding or removing one class — worth wiring to a settings switch, since
some users will always prefer the clean version.

Every theme in our [sci-fi collection](listing.php?type=themes) ships some
variation of this stack, tuned per palette. If you're building glowing
elements to sit under the scanlines, the free
[CSS Glow Generator](item.php?type=utilities&slug=css-glow-generator) will
save you the shadow arithmetic.
