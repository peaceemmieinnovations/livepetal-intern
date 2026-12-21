# LivePetal Intern motion design

Preview-first upgrade on `rebuild/livepetal-intern-perfect`. No merge or deploy is implied by this document.

## System
- Existing GSAP dependency + ScrollTrigger; no new package.
- Hero word reveal with gradient shine, magnetic CTAs, mouse/scroll parallax, floating glass card.
- Skills marquee (pauses on hover/focus), scroll progress bar, reveal batches, sticky six-month storytelling rail with active steps.
- Animated counters only for real stats already supplied by the controller; zero stats remain hidden.
- Tilt + pointer glow on cards, course-card underline/progress shimmer, founding gallery clip reveals and image zoom.
- View Transitions for page changes where supported; Livewire navigation re-initialises motion and reverts prior GSAP context.

## Accessibility and performance
- `prefers-reduced-motion` disables animation, marquee, tilt, parallax and page transitions; counters are not forced.
- Content is server-rendered and visible without JavaScript; reveal states are applied by GSAP only.
- Tilt/magnetic/hero pointer effects run only on hover-capable fine pointers; mobile disables tilt and slows marquee.
- Transform/opacity/clip-path animation only; images keep lazy loading outside the hero.

## Cinematic v2
- Hero scroll-scrub: title recedes, figures rotate/drift at different speeds, grid fades.
- Split-character headings (`data-split`), reveal variants (`data-reveal="left|right|zoom|clip"`).
- Six-month journey: pinned horizontal scroll on desktop, swipe-snap track on mobile, static wrap under reduced motion.
- Velocity-reactive marquee, cursor glow (fine pointer only), page-transition veil on navigate links.
- Founding gallery lightbox: click/Enter opens, Esc/backdrop closes, focus-visible ring.
- All motion gated by `prefers-reduced-motion`; content is never hidden without JS.

## Design v3 — palette + hero
Forest ink `#04120d`, emerald, lime `#a3e635`, gold `#fbbf24`, petal rose `#fb7185`, warm ivory type.
Hero: gradient mesh + grain, stacked Learn/Build/Prove gradient lines, arch photo with lime ring,
depth-layer pointer parallax, honest chips (6 months / daily records / verified projects), scroll cue.
Mobile + reduced-motion safeguards preserved; focus ring lime on hero.
