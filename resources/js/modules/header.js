export function initHeader(motion) {
    const header = document.querySelector('[data-header]');
    if (!header) return;

    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 10);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Desktop dropdown (hover handled in CSS; button toggles for keyboard/touch).
    header.querySelectorAll('[data-dropdown]').forEach((item) => {
        const btn = item.querySelector('[data-dropdown-toggle]');
        const set = (open) => { item.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', String(open)); };
        btn.addEventListener('click', () => set(!item.classList.contains('is-open')));
        item.addEventListener('keydown', (e) => { if (e.key === 'Escape') { set(false); btn.focus(); } });
        document.addEventListener('click', (e) => { if (!item.contains(e.target)) set(false); });
    });

    // Mobile menu
    const toggle = header.querySelector('[data-menu-toggle]');
    const menu = header.querySelector('[data-mobile-menu]');
    if (!toggle || !menu) return;
    const setMenu = (open) => {
        toggle.setAttribute('aria-expanded', String(open));
        menu.hidden = !open;
        document.body.classList.toggle('menu-open', open);
        open ? motion.lenis?.stop() : motion.lenis?.start();
        if (open && !motion.reduced) {
            motion.gsap.from(menu.querySelectorAll('.mobile-menu__link'), { y: 30, opacity: 0, stagger: 0.05, duration: 0.5, ease: 'power3.out' });
        }
    };
    toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { setMenu(false); toggle.focus(); }
    });
    window.matchMedia('(min-width: 1120px)').addEventListener('change', (e) => e.matches && setMenu(false));
}
