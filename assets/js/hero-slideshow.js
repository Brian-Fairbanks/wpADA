document.querySelectorAll('[data-hero-slides]').forEach((hero) => {
    const slides = JSON.parse(hero.dataset.heroSlides);
    const photo = hero.querySelector('.pfd-hero-photo');
    const toggle = hero.querySelector('.pfd-hero-playback');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const canPlay = slides.length > 1 || slides.some((slide) => slide.type === 'video' || slide.motion !== 'none');
    let playing = false;
    let active;
    let pending;
    let timer;
    let failures = 0;

    function updateControl() {
        toggle.dataset.playing = String(playing);
        toggle.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
    }

    function stop() {
        playing = false;
        clearTimeout(timer);
        pending?.remove();
        pending = null;
        if (active?.video) active.media.pause();
        hero.classList.add('is-paused');
        updateControl();
    }

    function advance() {
        loadSlide(((active?.index ?? -1) + 1) % slides.length);
    }

    function skip(index) {
        if (++failures >= slides.length) {
            stop();
            return;
        }
        loadSlide((index + 1) % slides.length);
    }

    function playActive() {
        if (!playing || !active) return;

        const { index, media, video } = active;
        const { duration } = slides[index];
        if (!video) {
            failures = 0;
            timer = setTimeout(advance, duration * 1000);
            return;
        }

        media.play().then(() => {
            if (!playing || active?.media !== media) return;
            failures = 0;
            if (duration !== null) {
                timer = setTimeout(advance, Math.max(0, duration - media.currentTime) * 1000);
            }
        }).catch(() => {
            if (playing && active?.media === media) skip(index);
        });
    }

    function loadSlide(index) {
        clearTimeout(timer);
        pending?.remove();
        if (active?.video) active.media.pause();

        const slide = slides[index];
        const video = slide.type === 'video';
        const layer = document.createElement('div');
        const media = document.createElement(video ? 'video' : 'img');
        layer.className = 'pfd-hero-slide';
        layer.dataset.motion = slide.motion;
        layer.style.setProperty('--pfd-slide-duration', `${slide.duration ?? 7}s`);
        pending = layer;

        function failed() {
            if (pending !== layer && active?.layer !== layer) return;
            if (pending === layer) {
                pending = null;
            } else {
                active = null;
            }
            layer.remove();
            if (playing) skip(index);
        }

        function ready() {
            if (pending !== layer) return;
            clearTimeout(timer);
            const previous = active;
            pending = null;
            active = { index, layer, media, video };
            layer.classList.add('is-visible');
            if (previous) setTimeout(() => previous.layer.remove(), 500);
            playActive();
        }

        if (video) {
            media.muted = true;
            media.playsInline = true;
            media.preload = 'auto';
            if (slide.poster) media.poster = slide.poster;
            media.addEventListener('ended', () => {
                if (playing && active?.media === media) advance();
            });
        } else {
            media.alt = '';
        }

        media.addEventListener('error', failed, { once: true });
        media.addEventListener(video ? 'loadeddata' : 'load', ready, { once: true });
        layer.append(media);
        photo.append(layer);
        timer = setTimeout(failed, 12000);
        media.src = slide.src;
    }

    function start() {
        failures = 0;
        playing = true;
        hero.classList.remove('is-paused');
        updateControl();
        if (active) playActive();
        else advance();
    }

    if (!canPlay) {
        loadSlide(0);
        return;
    }

    toggle.hidden = false;
    toggle.addEventListener('click', () => playing ? stop() : start());
    reducedMotion.addEventListener('change', ({ matches }) => { if (matches) stop(); });
    if (!reducedMotion.matches) start();
});
