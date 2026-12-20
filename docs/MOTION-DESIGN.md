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
