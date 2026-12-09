import { initMotion } from './modules/motion';
import { initHeader } from './modules/header';
import { initAccordions } from './modules/accordion';
import { initRotator, initCyclers, initCounters } from './modules/rotators';
import { initCarousels } from './modules/carousel';
import { initTabs } from './modules/tabs';
import { initVideos } from './modules/video';
import { initForms } from './modules/form';
import { initSubnav } from './modules/subnav';

const ready = (fn) => (document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', fn) : fn());

ready(() => {
    const motion = initMotion();
    initHeader(motion);
    initAccordions();
    initRotator(motion);
    initCyclers(motion);
    initCounters(motion);
    initCarousels();
    initTabs(motion);
    initVideos();
    initForms(motion);
    initSubnav(motion);
});
