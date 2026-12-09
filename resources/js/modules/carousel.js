/** Native scroll-snap carousel: buttons, progress, drag (mouse), keyboard, touch. */
export function initCarousels() {
    document.querySelectorAll('[data-carousel]').forEach((root) => {
        const track = root.querySelector('[data-carousel-track]');
        const slides = [...track.children];
        const dots = [...root.querySelectorAll('[data-carousel-dot]')];
        const prev = root.querySelector('[data-carousel-prev]');
        const next = root.querySelector('[data-carousel-next]');
        if (!slides.length) return;

        const step = () => slides[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 20);
        const go = (dir) => track.scrollBy({ left: dir * step(), behavior: 'smooth' });
        prev?.addEventListener('click', () => go(-1));
        next?.addEventListener('click', () => go(1));

        const update = () => {
            const max = track.scrollWidth - track.clientWidth;
            const idx = Math.round(track.scrollLeft / step());
            dots.forEach((d, i) => d.classList.toggle('is-active', i === Math.min(idx, dots.length - 1)));
            if (prev) prev.disabled = track.scrollLeft <= 2;
            if (next) next.disabled = track.scrollLeft >= max - 2;
        };
        track.addEventListener('scroll', () => requestAnimationFrame(update), { passive: true });
        window.addEventListener('resize', update);
        update();

        track.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
            if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
        });

        // Mouse drag (touch uses native scrolling).
        let down = false, startX = 0, startLeft = 0, moved = false;
        track.addEventListener('pointerdown', (e) => {
            if (e.pointerType !== 'mouse') return;
            down = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft;
        });
        window.addEventListener('pointermove', (e) => {
            if (!down) return;
            const dx = e.clientX - startX;
            if (Math.abs(dx) > 5) { moved = true; track.classList.add('is-dragging'); }
            track.scrollLeft = startLeft - dx;
        });
        window.addEventListener('pointerup', () => {
            if (!down) return;
            down = false;
            track.classList.remove('is-dragging');
            if (moved) { const i = Math.round(track.scrollLeft / step()); track.scrollTo({ left: i * step(), behavior: 'smooth' }); }
        });
        track.addEventListener('click', (e) => { if (moved) { e.preventDefault(); moved = false; } }, true);

        // Wheel: let vertical page scroll pass through; horizontal trackpad gestures scroll the track.
        track.addEventListener('wheel', (e) => { if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) e.stopPropagation(); }, { passive: true });
    });
}
