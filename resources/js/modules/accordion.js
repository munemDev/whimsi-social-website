import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** Accessible accordion: button[aria-expanded] controls a region; animated height. */
export function initAccordions() {
    document.querySelectorAll('[data-accordion]').forEach((group) => {
        const single = group.hasAttribute('data-accordion-single');
        const items = [...group.querySelectorAll(':scope > [data-accordion-item]')];

        const set = (item, open) => {
            const btn = item.querySelector('[data-accordion-trigger]');
            const panel = item.querySelector('[data-accordion-panel]');
            if ((btn.getAttribute('aria-expanded') === 'true') === open) return;
            btn.setAttribute('aria-expanded', String(open));
            item.classList.toggle('is-open', open);

            if (reduced()) { panel.hidden = !open; ScrollTrigger.refresh(); return; }
            gsap.killTweensOf(panel);
            if (open) {
                panel.hidden = false;
                gsap.fromTo(panel, { height: 0, opacity: 0 }, { height: 'auto', opacity: 1, duration: 0.5, ease: 'power3.out', onComplete: () => ScrollTrigger.refresh() });
            } else {
                gsap.to(panel, { height: 0, opacity: 0, duration: 0.4, ease: 'power3.inOut', onComplete: () => { panel.hidden = true; gsap.set(panel, { clearProps: 'height,opacity' }); ScrollTrigger.refresh(); } });
            }
        };

        items.forEach((item) => {
            item.querySelector('[data-accordion-trigger]').addEventListener('click', (e) => {
                const open = e.currentTarget.getAttribute('aria-expanded') !== 'true';
                if (single && open) items.forEach((other) => other !== item && set(other, false));
                set(item, open);
            });
        });
    });
}
