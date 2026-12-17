document.querySelectorAll('[data-hero-slides]').forEach((hero) => {
    const slides = JSON.parse(hero.dataset.heroSlides);
    const photo = hero.querySelector('.pfd-hero-photo');
    const toggle = hero.querySelector('.pfd-hero-playback');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const canPlay = slides.length > 1 || slides.some((slide) => slide.type === 'video' || slide.motion !== 'none');
    let playing = false;
    let active;
    let pending;
    let retiring;
    let slideTimer;
    let loadTimer;
    let advanceRequested = false;
    let failures = 0;

    function updateControl() {
        toggle.dataset.playing = String(playing);
        toggle.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
    }

    function stopWatching(item) {
        if (item?.frameCallback !== undefined) {
            item.media.cancelVideoFrameCallback(item.frameCallback);
            item.frameCallback = undefined;
        }
    }

    function remove(item) {
        if (!item) return;
        stopWatching(item);
        if (item.video) {
            item.media.pause();
            item.media.removeAttribute('src');
            item.media.load();
        }
        item.layer.remove();
    }

    function stop() {
        playing = false;
        advanceRequested = false;
        clearTimeout(slideTimer);
        clearTimeout(loadTimer);
        remove(pending);
        remove(retiring);
        pending = null;
        retiring = null;
        stopWatching(active);
        if (active?.video) active.media.pause();
        hero.classList.add('is-paused');
        updateControl();
    }

    function nextIndex() {
        return ((active?.index ?? -1) + 1) % slides.length;
    }

    function advance() {
        advanceRequested = true;
        if (pending) showPending();
        else loadSlide(nextIndex());
    }

    function skip(index) {
        if (++failures >= slides.length) {
            stop();
            return;
        }
        loadSlide((index + 1) % slides.length);
    }

    function checkVideo(item) {
        if (!playing || active !== item) return;
        const { media, index } = item;
        const end = Math.min(media.duration, slides[index].duration ?? Infinity);
        if (!Number.isFinite(end)) return;

        const untilFade = end - Math.min(0.5, end / 2) - media.currentTime;
        if (untilFade <= 0) {
            advance();
        } else if (untilFade <= 2 && !pending) {
            loadSlide(nextIndex());
        }
    }

    function watchVideo(item) {
        if (!playing || active !== item) return;
        checkVideo(item);
        if (playing && active === item && item.media.requestVideoFrameCallback) {
            item.frameCallback = item.media.requestVideoFrameCallback(() => {
                item.frameCallback = undefined;
                watchVideo(item);
            });
        }
    }

    function playActive() {
        if (!playing || !active) return;

        const item = active;
        if (!item.video) {
            failures = 0;
            slideTimer = setTimeout(advance, slides[item.index].duration * 1000);
            return;
        }

        item.media.play().then(() => {
            if (!playing || active !== item) return;
            failures = 0;
            stopWatching(item);
            watchVideo(item);
        }).catch(() => {
            if (playing && active === item) {
                advanceRequested = true;
                if (pending) showPending();
                else skip(item.index);
            }
        });
    }

    function showPending() {
        if (!advanceRequested || !pending?.ready) return;

        clearTimeout(slideTimer);
        const previous = active;
        stopWatching(previous);
        remove(retiring);
        retiring = previous;
        active = pending;
        pending = null;
        advanceRequested = false;
        active.layer.classList.add('is-visible');

        if (previous) {
            // Keep the outgoing clip moving until the incoming slide has faded in.
            setTimeout(() => {
                if (retiring !== previous) return;
                remove(previous);
                retiring = null;
            }, reducedMotion.matches ? 0 : 450);
        }
        playActive();
    }

    function loadSlide(index) {
        clearTimeout(loadTimer);
        remove(pending);

        const slide = slides[index];
        const video = slide.type === 'video';
        const layer = document.createElement('div');
        const media = document.createElement(video ? 'video' : 'img');
        const item = { index, layer, media, video, ready: false };
        layer.className = 'pfd-hero-slide';
        layer.dataset.motion = slide.motion;
        layer.style.setProperty('--pfd-slide-duration', `${slide.duration ?? 7}s`);
        pending = item;

        function failed() {
            if (pending === item) {
                clearTimeout(loadTimer);
                pending = null;
            } else if (active === item) {
                active = null;
                advanceRequested = true;
            } else {
                return;
            }
            remove(item);
            if (!playing) return;
            if (pending) showPending();
            else skip(index);
        }

        function ready() {
            if (pending !== item) return;
            clearTimeout(loadTimer);
            item.ready = true;
            showPending();
        }

        if (video) {
            media.muted = true;
            media.playsInline = true;
            media.preload = 'auto';
            if (slide.poster) media.poster = slide.poster;
            if (!media.requestVideoFrameCallback) {
                media.addEventListener('timeupdate', () => checkVideo(item));
            }
            media.addEventListener('ended', () => {
                if (playing && active === item) advance();
            });
        } else {
            media.alt = '';
        }

        media.addEventListener('error', failed, { once: true });
        media.addEventListener(video ? 'loadeddata' : 'load', ready, { once: true });
        layer.append(media);
        photo.append(layer);
        loadTimer = setTimeout(failed, 12000);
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
        advance();
        return;
    }

    toggle.hidden = false;
    toggle.addEventListener('click', () => playing ? stop() : start());
    reducedMotion.addEventListener('change', ({ matches }) => { if (matches) stop(); });
    if (!reducedMotion.matches) start();
});
