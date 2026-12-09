/**
 * ARIA tabs with optional autoplay + progress bars (testimonials) and
 * prev/next buttons. Arrow keys move between tabs.
 */
export function initTabs({ gsap, reduced }) {
    document.querySelectorAll('[data-tabs]').forEach((root) => {
        const tabs = [...root.querySelectorAll('[data-tab]')];
        const panels = [...root.querySelectorAll('[data-tab-panel]')];
        const bars = [...root.querySelectorAll('[data-tab-bar]')];
        const delay = Number(root.dataset.autoplay) || 0;
        let current = 0, timer = null, tween = null;

        const show = (i, focus = false) => {
            current = (i + tabs.length) % tabs.length;
            tabs.forEach((t, n) => { t.setAttribute('aria-selected', String(n === current)); t.tabIndex = n === current ? 0 : -1; });
            panels.forEach((p, n) => {
                p.hidden = n !== current;
                if (n === current && !reduced) gsap.fromTo(p, { opacity: 0, y: 16 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power3.out' });
            });
            if (focus) tabs[current].focus();
            bars.forEach((b, n) => b.classList.toggle('is-done', n < current));
            schedule();
        };

        const schedule = () => {
            clearTimeout(timer); tween?.kill();
            bars.forEach((b) => gsap.set(b.querySelector('i'), { width: b.classList.contains('is-done') ? '100%' : 0 }));
            if (!delay || reduced) { if (bars[current]) gsap.set(bars[current].querySelector('i'), { width: '100%' }); return; }
            const fill = bars[current]?.querySelector('i');
            if (fill) tween = gsap.fromTo(fill, { width: 0 }, { width: '100%', duration: delay / 1000, ease: 'none' });
            timer = setTimeout(() => show(current + 1), delay);
        };

        tabs.forEach((t, i) => {
            t.addEventListener('click', () => show(i));
            t.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowRight') { e.preventDefault(); show(current + 1, true); }
                if (e.key === 'ArrowLeft') { e.preventDefault(); show(current - 1, true); }
            });
        });
        root.querySelector('[data-tab-prev]')?.addEventListener('click', () => show(current - 1));
        root.querySelector('[data-tab-next]')?.addEventListener('click', () => show(current + 1));

        // Pause autoplay while the user is interacting or the section is off-screen.
        if (delay && !reduced) {
            const pause = () => { clearTimeout(timer); tween?.pause(); };
            const resume = () => { tween?.resume(); const left = tween ? (1 - tween.progress()) * delay : delay; clearTimeout(timer); timer = setTimeout(() => show(current + 1), left); };
            root.addEventListener('mouseenter', pause); root.addEventListener('mouseleave', resume);
            root.addEventListener('focusin', pause); root.addEventListener('focusout', resume);
            new IntersectionObserver(([en]) => (en.isIntersecting ? resume() : pause())).observe(root);
        }
        show(0);
    });
}
