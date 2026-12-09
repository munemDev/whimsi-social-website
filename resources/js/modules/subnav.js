/** Sticky in-page nav on service pages: highlights the section in view. */
export function initSubnav({ ScrollTrigger }) {
    const nav = document.querySelector('[data-subnav]');
    if (!nav) return;
    const links = [...nav.querySelectorAll('a[href^="#"]')];
    const setActive = (id) => links.forEach((a) => {
        const on = a.getAttribute('href') === '#' + id;
        a.classList.toggle('is-active', on);
        on ? a.setAttribute('aria-current', 'true') : a.removeAttribute('aria-current');
        // Horizontal-only centring (scrollIntoView would also move the page).
        if (on) {
            const list = a.closest('[data-subnav-list]');
            if (list && list.scrollWidth > list.clientWidth) {
                list.scrollTo({ left: a.offsetLeft - list.clientWidth / 2 + a.offsetWidth / 2, behavior: 'smooth' });
            }
        }
    });
    links.forEach((a) => {
        const sec = document.querySelector(a.getAttribute('href'));
        if (!sec) return;
        ScrollTrigger.create({
            trigger: sec, start: 'top 45%', end: 'bottom 45%',
            onToggle: (self) => self.isActive && setActive(sec.id),
        });
    });
}
