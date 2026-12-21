import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
let ctx;

function splitTitle(el) {
    if (!el || el.dataset.split) return;
    el.dataset.split = '1';
    el.setAttribute('aria-label', el.textContent.trim());
    const words = el.textContent.trim().split(/\s+/);
    el.innerHTML = words.map((w, i) =>
        `<span class="lp-word" aria-hidden="true"><span class="${i === words.length - 1 ? 'lp-accent' : ''}">${w}</span></span>`
    ).join(' ');
}

function counters() {
    document.querySelectorAll('[data-counter]:not([data-counted])').forEach((el) => { el.dataset.counted = '1';
        const raw = (el.dataset.counter || el.textContent).trim();
        const match = raw.match(/^([\d,]+(?:\.\d+)?)(.*)$/);
        if (!match) return;
        const end = parseFloat(match[1].replaceAll(',', ''));
        const suffix = match[2] || '';
        const decimals = (match[1].split('.')[1] || '').length;
        const obj = { value: 0 };
        gsap.fromTo(obj, { value: 0 }, {
            value: end, duration: 1.6, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            onUpdate: () => { el.textContent = obj.value.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix; },
        });
    });
}

function initMotion() {
    ctx?.revert();
    document.querySelector('.lp-scroll-progress')?.remove();
    if (reduceMotion.matches) return;

    const bar = document.createElement('div');
    bar.className = 'lp-scroll-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    ctx = gsap.context(() => {
        gsap.to(bar, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });

        // Hero lines are authored as nowrap spans; splitting words here
        // destroyed the lines and let the final period wrap alone.
        const hero = gsap.timeline({ defaults: { ease: 'power3.out' } });
        hero.from('[data-hero-badge]', { autoAlpha: 0, y: 16, duration: .6 })
            .from('[data-hero-title] .lp-word > span', { yPercent: 115, rotate: 2, duration: .9, stagger: .09 }, '-=.3')
            .from('[data-hero-copy]', { autoAlpha: 0, y: 22, duration: .7 }, '-=.45')
            .from('[data-hero-cta] > *', { autoAlpha: 0, y: 16, scale: .96, duration: .55, stagger: .08 }, '-=.4')
            .from('[data-hero-figure]', { autoAlpha: 0, y: 44, rotate: (i) => i ? 2.5 : -2.5, clipPath: 'inset(12% 8% 12% 8% round 2rem)', duration: 1, stagger: .14 }, '-=.65')
            .from('[data-float-card]', { autoAlpha: 0, y: 20, scale: .94, duration: .6 }, '-=.45');

        gsap.to('[data-float-card]', { y: -9, duration: 2.6, ease: 'sine.inOut', repeat: -1, yoyo: true, delay: 1.4 });
        document.querySelectorAll('[data-parallax]').forEach((el) => {
            const speed = parseFloat(el.dataset.parallax || '0.12');
            gsap.to(el, { y: () => -window.innerHeight * speed, ease: 'none',
                scrollTrigger: { trigger: el.closest('section') || el, start: 'top bottom', end: 'bottom top', scrub: 0.6 } });
        });
        document.querySelectorAll('[data-parallax-img]').forEach((img) => {
            gsap.fromTo(img, { scale: 1.14, yPercent: -4 }, { yPercent: 4, ease: 'none',
                scrollTrigger: { trigger: img, start: 'top bottom', end: 'bottom top', scrub: 0.7 } });
        });

        document.querySelectorAll('[data-reveal-group]').forEach((group) => {
            gsap.from(group.children, { autoAlpha: 0, y: 38, rotateX: 5, transformOrigin: '50% 100%', duration: .8, ease: 'power3.out', stagger: .1,
                scrollTrigger: { trigger: group, start: 'top 84%', once: true } });
        });
        document.querySelectorAll('[data-gallery-card], [data-gallery-item]').forEach((card, i) => {
            gsap.from(card, { autoAlpha: 0, y: 46, rotate: i % 2 ? 1.4 : -1.4, clipPath: 'inset(8% 6% 8% 6% round 1.5rem)', duration: .9, ease: 'power3.out',
                scrollTrigger: { trigger: card, start: 'top 90%', once: true } });
        });

        const story = document.querySelector('[data-story]');
        if (story) {
            gsap.to(story.querySelector('.story-rail-fill'), { scaleY: 1, ease: 'none',
                scrollTrigger: { trigger: story, start: 'top 65%', end: 'bottom 55%', scrub: 0.4 } });
            story.querySelectorAll('[data-story-step]').forEach((step) => {
                ScrollTrigger.create({ trigger: step, start: 'top 62%', end: 'bottom 42%',
                    onToggle: (self) => step.classList.toggle('is-active', self.isActive) });
            });
        }
        document.querySelectorAll('[data-progress]').forEach((wrap) => {
            const fill = wrap.firstElementChild;
            if (!fill) return;
            gsap.to(fill, { width: `${Math.min(100, Math.max(0, parseFloat(wrap.dataset.progress || '0')))}%`, duration: 1.3, ease: 'power3.out',
                scrollTrigger: { trigger: wrap, start: 'top 90%', once: true } });
        });
        counters();
        cinematic();

        if (finePointer.matches) {
            document.querySelectorAll('[data-tilt]').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const r = card.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
                    card.style.setProperty('--mx', `${x * 100}%`);
                    card.style.setProperty('--my', `${y * 100}%`);
                    card.style.setProperty('--ry', `${(x - .5) * 7}deg`);
                    card.style.setProperty('--rx', `${(.5 - y) * 7}deg`);
                });
                card.addEventListener('pointerleave', () => {
                    card.style.setProperty('--rx', '0deg'); card.style.setProperty('--ry', '0deg');
                });
            });
            document.querySelectorAll('[data-magnetic]').forEach((el) => {
                el.addEventListener('pointermove', (e) => {
                    const r = el.getBoundingClientRect();
                    gsap.to(el, { x: (e.clientX - r.left - r.width / 2) * .18, y: (e.clientY - r.top - r.height / 2) * .28, duration: .4, ease: 'power3.out' });
                });
                el.addEventListener('pointerleave', () => gsap.to(el, { x: 0, y: 0, duration: .55, ease: 'elastic.out(1, .45)' }));
            });
            const heroSection = document.querySelector('[data-motion-hero]');
            heroSection?.addEventListener('pointermove', (e) => {
                const x = e.clientX / window.innerWidth - .5, y = e.clientY / window.innerHeight - .5;
                gsap.to('[data-hero-figure]', { x: x * 14, rotateY: x * 3, duration: .7, ease: 'power2.out', overwrite: 'auto' });
                gsap.to('.hero-orb', { x: x * -34, y: y * -22, duration: 1, overwrite: 'auto' });
                gsap.to('.hero-orb-delay', { x: x * 28, y: y * 18, duration: 1, overwrite: 'auto' });
            });
        }
    });
    ScrollTrigger.refresh();
}

document.addEventListener('DOMContentLoaded', () => { initMotion(); galleryLightbox(); cursorGlowAndVeil(); });
document.addEventListener('livewire:navigated', () => { initMotion(); galleryLightbox(); cursorGlowAndVeil(); });
reduceMotion.addEventListener?.('change', initMotion);

function splitChars(el) {
    if (!el || el.dataset.chars) return;
    el.dataset.chars = '1';
    el.setAttribute('aria-label', el.textContent.trim());
    // Group chars inside a nowrap word wrapper: bare inline-block chars let
    // the browser break mid-word on mobile ("stud / ents").
    const escapeHtml = (c) => c.replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[m]));
    el.innerHTML = el.textContent.trim().split(/\s+/).map((word) =>
        `<span class="lp-split-word" aria-hidden="true">${[...word].map((c) =>
            `<span class="lp-char" aria-hidden="true">${escapeHtml(c)}</span>`).join('')}</span>`
    ).join(' ');
}

function cinematic() {
    const hero = document.querySelector('[data-cinematic]');
    if (hero) {
        gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.8 } })
            .to('[data-hero-title]', { y: -70, scale: .94, autoAlpha: .25, ease: 'none' }, 0)
            .to('[data-hero-figure]', { y: (i) => i ? -110 : -55, rotate: (i) => i ? 3 : -3, scale: 1.04, ease: 'none' }, 0)
            .to('.hero-grid', { y: 90, autoAlpha: .08, ease: 'none' }, 0)
            .to('[data-float-card]', { y: -130, rotate: -2, ease: 'none' }, 0);
    }
    document.querySelectorAll('[data-split]').forEach((el) => {
        splitChars(el);
        gsap.from(el.querySelectorAll('.lp-char'), { yPercent: 90, rotateX: -70, autoAlpha: 0, duration: .7, ease: 'back.out(1.6)', stagger: .018,
            scrollTrigger: { trigger: el, start: 'top 86%', once: true } });
    });
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        const kind = el.dataset.reveal;
        const from = kind === 'left' ? { x: -70 } : kind === 'right' ? { x: 70 }
            : kind === 'zoom' ? { scale: .9 } : kind === 'clip' ? { clipPath: 'inset(0 0 100% 0 round 2rem)' } : { y: 40 };
        gsap.from(el, { ...from, autoAlpha: 0, duration: 1, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
    });
    const mm = gsap.matchMedia();
    mm.add('(min-width: 1024px)', () => {
        document.querySelectorAll('[data-horizontal]').forEach((wrap) => {
            const track = wrap.querySelector('.lp-htrack');
            if (!track) return;
            const dist = () => Math.max(0, track.scrollWidth - wrap.clientWidth);
            gsap.to(track, { x: () => -dist(), ease: 'none',
                scrollTrigger: { trigger: wrap, start: 'top 72%', end: () => `+=${dist()}`, scrub: 0.7, pin: true, anticipatePin: 1, invalidateOnRefresh: true } });
            track.querySelectorAll('[data-story-step]').forEach((card, i) => {
                gsap.fromTo(card, { rotate: i % 2 ? 1.6 : -1.6, y: 26 }, { rotate: 0, y: 0, ease: 'none',
                    scrollTrigger: { trigger: wrap, start: 'top 72%', end: () => `+=${dist()}`, scrub: 0.7 } });
            });
        });
    });
    document.querySelectorAll('.lp-marquee-track').forEach((track) => {
        const tween = gsap.to(track, { xPercent: -50, repeat: -1, duration: 26, ease: 'none' });
        track.style.animation = 'none';
        ScrollTrigger.create({ start: 0, end: 'max',
            onUpdate: (self) => gsap.to(tween, { timeScale: gsap.utils.clamp(0.6, 4, 1 + Math.abs(self.getVelocity()) / 900), duration: .4, overwrite: true }) });
    });
}

function galleryLightbox() {
    const items = [...document.querySelectorAll('[data-gallery-item] img, [data-gallery-card] img')];
    if (!items.length) return;
    let dlg = document.querySelector('.lp-lightbox');
    if (!dlg) {
        dlg = document.createElement('dialog');
        dlg.className = 'lp-lightbox';
        dlg.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure>';
        dlg.addEventListener('click', () => dlg.close());
        document.body.appendChild(dlg);
    }
    items.forEach((img) => {
        const host = img.closest('[data-gallery-item],[data-gallery-card]');
        host?.setAttribute('tabindex', '0');
        const open = () => {
            const big = dlg.querySelector('img');
            big.src = img.currentSrc || img.src; big.alt = img.alt;
            dlg.querySelector('figcaption').textContent = host?.querySelector('figcaption')?.textContent.trim() || img.alt;
            dlg.showModal();
            if (!reduceMotion.matches) gsap.from(big, { scale: .92, autoAlpha: 0, rotate: -1, duration: .55, ease: 'power3.out' });
        };
        host?.addEventListener('click', open);
        host?.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(); } });
    });
}

function cursorGlowAndVeil() {
    if (!finePointer.matches || reduceMotion.matches) return;
    const glow = document.createElement('div');
    glow.className = 'lp-cursor-glow'; glow.setAttribute('aria-hidden', 'true');
    document.body.appendChild(glow);
    const xTo = gsap.quickTo(glow, 'x', { duration: .55, ease: 'power3' });
    const yTo = gsap.quickTo(glow, 'y', { duration: .55, ease: 'power3' });
    window.addEventListener('pointermove', (e) => { xTo(e.clientX); yTo(e.clientY); }, { passive: true });
    document.querySelectorAll('a[wire\\:navigate], a[data-veil]').forEach((a) => {
        a.addEventListener('click', () => {
            const veil = document.createElement('div');
            veil.className = 'lp-veil'; document.body.appendChild(veil);
            gsap.to(veil, { clipPath: 'inset(0% 0 0 0)', duration: .45, ease: 'power3.inOut',
                onComplete: () => setTimeout(() => veil.remove(), 700) });
        });
    });
}

// Design v3: hero depth layers follow pointer (desktop, motion-safe)
if (window.matchMedia('(pointer:fine)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-hero-v3]').forEach((hero) => {
        hero.addEventListener('pointermove', (e) => {
            const r = hero.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
            hero.querySelectorAll('[data-depth]').forEach((el) => {
                const d = parseFloat(el.dataset.depth || '10');
                gsap.to(el, { x: x * d, y: y * d, duration: .8, ease: 'power2.out', overwrite: 'auto' });
            });
        });
    });
}

// Course quiz answered-progress (progressive enhancement)
document.addEventListener('change', (e) => {
  const form = e.target.closest?.('[data-quiz-form]');
  if (!form) return;
  const total = Number(form.dataset.quizTotal || 0);
  const answered = new Set([...form.querySelectorAll('input[type=radio]:checked')].map(i => i.name)).size;
  const bar = form.querySelector('[data-quiz-bar]');
  const label = form.querySelector('[data-quiz-label]');
  if (bar && total) bar.style.width = Math.round(answered / total * 100) + '%';
  if (label) label.textContent = answered + ' of ' + total + ' answered';
});

// Beginner task checklists: ticks survive refresh on this device.
function initTaskChecks() {
    document.querySelectorAll('[data-task-check]:not([data-task-bound])').forEach((box) => {
        box.dataset.taskBound = '1';
        try { box.checked = localStorage.getItem(box.dataset.taskCheck) === '1'; } catch (e) {}
        box.addEventListener('change', () => {
            try { localStorage.setItem(box.dataset.taskCheck, box.checked ? '1' : '0'); } catch (e) {}
        });
    });
}
document.addEventListener('DOMContentLoaded', initTaskChecks);
document.addEventListener('livewire:navigated', initTaskChecks);
new MutationObserver(initTaskChecks).observe(document.documentElement, { childList: true, subtree: true });
