/** Hero keyword rotator: masked vertical slide, fixed-height box → no layout shift. */
export function initRotator({ gsap, reduced }) {
    document.querySelectorAll('[data-rotator]').forEach((box) => {
        const words = [...box.children];
        if (words.length < 2 || reduced) return;
        let i = 0;
        // Size the box to the widest word to prevent reflow.
        const fit = () => { box.style.minWidth = Math.max(...words.map((w) => w.scrollWidth)) + 'px'; };
        fit(); window.addEventListener('resize', fit);
        gsap.set(words, { yPercent: 100, opacity: 0 });
        gsap.set(words[0], { yPercent: 0, opacity: 1 });
        setInterval(() => {
            if (document.hidden) return;
            const cur = words[i]; i = (i + 1) % words.length; const next = words[i];
            gsap.to(cur, { yPercent: -100, opacity: 0, duration: 0.55, ease: 'power3.in' });
            gsap.fromTo(next, { yPercent: 100, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.6, ease: 'power3.out', delay: 0.2 });
            cur.classList.remove('is-active'); next.classList.add('is-active');
        }, 1900);
    });
}

/** Generic class-swapping cycler (industries, words card). CSS handles the transition. */
export function initCyclers({ reduced }) {
    document.querySelectorAll('[data-cycler]').forEach((el) => {
        const items = [...el.querySelectorAll('[data-cycler-item]')];
        const dots = [...el.querySelectorAll('[data-cycler-dot]')];
        if (items.length < 2 || reduced) return;
        let i = 0;
        const interval = Number(el.dataset.interval) || 2000;
        let paused = false;
        el.addEventListener('mouseenter', () => (paused = true));
        el.addEventListener('mouseleave', () => (paused = false));
        setInterval(() => {
            if (paused || document.hidden) return;
            items[i].classList.remove('is-active'); dots[i]?.classList.remove('is-active');
            i = (i + 1) % items.length;
            items[i].classList.add('is-active'); dots[i]?.classList.add('is-active');
        }, interval);
    });
}

/** Count-up when scrolled into view; final value is already in the HTML. */
export function initCounters({ gsap, ScrollTrigger, reduced }) {
    if (reduced) return;
    document.querySelectorAll('[data-counter]').forEach((el) => {
        const to = Number(el.dataset.to);
        const obj = { v: Math.round(to * 0.6) };
        const fmt = new Intl.NumberFormat('en-US');
        el.textContent = fmt.format(obj.v);
        ScrollTrigger.create({
            trigger: el, start: 'top 85%', once: true,
            onEnter: () => gsap.to(obj, { v: to, duration: 2.2, ease: 'power2.out', onUpdate: () => (el.textContent = fmt.format(Math.round(obj.v))) }),
        });
    });
}
