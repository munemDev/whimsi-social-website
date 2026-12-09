import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

/**
 * Single animation loop: Lenis is driven by GSAP's ticker (no extra rAF loop),
 * and ScrollTrigger updates from Lenis scroll events.
 */
export function initMotion() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root = document.documentElement;

    if (reduced) {
        root.classList.add('reduced-motion');
        return { gsap, ScrollTrigger, lenis: null, reduced };
    }

    root.classList.add('motion-ok');

    const lenis = new Lenis({ duration: 1.1, smoothWheel: true, touchMultiplier: 1.2 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    // In-page anchor links scroll via Lenis, offset by the sticky header(s).
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href^="#"]');
        if (!a || a.getAttribute('href').length < 2) return;
        const target = document.querySelector(a.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const offset = (document.querySelector('[data-header]')?.offsetHeight || 0) + (document.querySelector('[data-subnav]')?.offsetHeight || 0) + 10;
        lenis.scrollTo(target, { offset: -offset });
        history.replaceState(null, '', a.getAttribute('href'));
    });

    initReveals();
    initHeroIntro();

    // Re-measure once fonts and media have settled.
    document.fonts?.ready.then(() => ScrollTrigger.refresh());
    window.addEventListener('load', () => ScrollTrigger.refresh());

    return { gsap, ScrollTrigger, lenis, reduced };
}

function initReveals() {
    const items = gsap.utils.toArray('[data-reveal]');
    gsap.set(items, { opacity: 0, y: 40 });
    ScrollTrigger.batch(items, {
        start: 'top 88%',
        once: true,
        onEnter: (batch) => gsap.to(batch, { opacity: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.08, overwrite: true }),
    });
    // Safety net: never leave content hidden (e.g. elements already above the fold on reload).
    setTimeout(() => {
        items.forEach((el) => {
            if (el.getBoundingClientRect().top < window.innerHeight && getComputedStyle(el).opacity === '0') {
                gsap.to(el, { opacity: 1, y: 0, duration: 0.6 });
            }
        });
    }, 1800);
}

function initHeroIntro() {
    const title = document.querySelector('[data-hero-title]');
    if (!title) return;
    const tl = gsap.timeline({ defaults: { ease: 'power4.out', duration: 1 } });
    tl.from(title, { y: 60, opacity: 0 })
        .from('.hero__kicker', { y: 30, opacity: 0 }, '-=0.7')
        .from('.hero__keyword', { y: 40, opacity: 0 }, '-=0.75')
        .from('.hero__ctas > *', { y: 20, opacity: 0, stagger: 0.08 }, '-=0.7')
        .from('[data-hero-media]', { y: 50, opacity: 0, rotate: -1.5 }, '-=0.9');
}
