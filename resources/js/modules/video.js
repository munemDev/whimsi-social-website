export function initVideos() {
    document.querySelectorAll('[data-video]').forEach((frame) => {
        const video = frame.querySelector('[data-video-el]');
        if (!video) return;
        const play = frame.querySelector('[data-video-play]');
        const mute = frame.querySelector('[data-video-mute]');

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            video.removeAttribute('autoplay'); video.pause();
        }
        const sync = () => {
            frame.classList.toggle('is-paused', video.paused);
            frame.classList.toggle('is-unmuted', !video.muted);
            play?.setAttribute('aria-label', video.paused ? 'Play showreel' : 'Pause showreel');
            mute?.setAttribute('aria-label', video.muted ? 'Unmute showreel' : 'Mute showreel');
        };
        play?.addEventListener('click', () => (video.paused ? video.play() : video.pause()));
        mute?.addEventListener('click', () => { video.muted = !video.muted; sync(); });
        ['play', 'pause', 'volumechange'].forEach((ev) => video.addEventListener(ev, sync));
        sync();

        // Pause when off-screen to save CPU/battery.
        new IntersectionObserver(([e]) => {
            if (!e.isIntersecting && !video.paused) { video.dataset.autoPaused = '1'; video.pause(); }
            else if (e.isIntersecting && video.dataset.autoPaused) { delete video.dataset.autoPaused; video.play().catch(() => {}); }
        }, { threshold: 0.15 }).observe(frame);
    });
}
