document.querySelectorAll('[data-hero-slides]').forEach((hero) => {
    const slides = JSON.parse(hero.dataset.heroSlides);
    const photo = hero.querySelector('.pfd-hero-photo');
    const toggle = hero.querySelector('.pfd-hero-playback');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const canPlay = slides.length > 1 || slides.some((slide) => slide.type === 'video' || slide.motion !== 'none');
    const failures = new Set();
    let lastShown;
    let remaining = shuffleSlides();
    let playing = false;
    let active;
    let pending;
    let retiring;
    let slideTimer;
    let loadTimer;
    let stallTimer;
    let advanceRequested = false;

    function shuffleSlides() {
        const order = slides.map((_, index) => index);
        for (let index = order.length - 1; index > 0; index--) {
            const swap = Math.floor(Math.random() * (index + 1));
            [order[index], order[swap]] = [order[swap], order[index]];
        }
        return order;
    }

    function consume(index) {
        const position = remaining.indexOf(index);
        if (position !== -1) remaining.splice(position, 1);
    }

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
        item.resizeObserver?.disconnect();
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
        clearTimeout(stallTimer);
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
        if (!remaining.length) remaining = shuffleSlides();
        if (remaining.length > 1 && remaining[0] === lastShown) {
            const swap = 1 + Math.floor(Math.random() * (remaining.length - 1));
            [remaining[0], remaining[swap]] = [remaining[swap], remaining[0]];
        }
        return remaining[0];
    }

    function advance() {
        advanceRequested = true;
        if (pending) showPending();
        else loadSlide(nextIndex());
    }

    function preloadNext() {
        if (!pending) loadSlide(nextIndex());
    }

    function skip(index) {
        failures.add(index);
        if (failures.size >= slides.length) {
            stop();
            return;
        }
        if (pending) showPending();
        else loadSlide(nextIndex());
    }

    function checkVideo(item) {
        if (!playing || active !== item) return;
        const { media, index } = item;
        const end = Math.min(media.duration, slides[index].duration ?? Infinity);
        if (!Number.isFinite(end)) return;

        const untilFade = end - Math.min(0.5, end / 2) - media.currentTime;
        if (untilFade <= 0) advance();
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
            failures.clear();
            slideTimer = setTimeout(advance, slides[item.index].duration * 1000);
            preloadNext();
            return;
        }

        item.media.play().then(() => {
            if (!playing || active !== item) return;
            failures.clear();
            stopWatching(item);
            watchVideo(item);
            if (active === item && !advanceRequested) preloadNext();
        }).catch(() => {
            if (playing && active === item) {
                advanceRequested = true;
                skip(item.index);
            }
        });
    }

    function showPending() {
        if (!advanceRequested || !pending?.ready) return;

        clearTimeout(slideTimer);
        clearTimeout(stallTimer);
        const previous = active;
        stopWatching(previous);
        remove(retiring);
        retiring = previous;
        active = pending;
        pending = null;
        advanceRequested = false;
        consume(active.index);
        lastShown = active.index;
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
                consume(index);
            } else if (active === item) {
                active = null;
                advanceRequested = true;
            } else {
                return;
            }
            remove(item);
            if (!playing) return;
            skip(index);
        }

        function ready() {
            if (pending !== item) return;
            clearTimeout(loadTimer);
            if (slide.framing) {
                const reframe = () => wpadaFrameHeroImage(layer, media, slide.framing);
                reframe();
                item.resizeObserver = new ResizeObserver(reframe);
                item.resizeObserver.observe(layer);
            }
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
            media.addEventListener('waiting', () => {
                if (!playing || active !== item) return;
                clearTimeout(stallTimer);
                stallTimer = setTimeout(() => {
                    if (playing && active === item) advance();
                }, 2000);
            });
            media.addEventListener('playing', () => {
                if (active === item) clearTimeout(stallTimer);
            });
            media.addEventListener('ended', () => {
                if (playing && active === item) advance();
            });
        } else {
            media.alt = '';
            if (slide.framing) layer.classList.add('has-framing');
        }

        media.addEventListener('error', failed, { once: true });
        media.addEventListener(video ? 'canplay' : 'load', ready, { once: true });
        layer.append(media);
        photo.append(layer);
        loadTimer = setTimeout(failed, 12000);
        media.src = slide.src;
    }

    function start() {
        failures.clear();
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
    if (!reducedMotion.matches) {
        start();
    } else {
        const still = remaining.find((index) => slides[index].framing);
        if (still !== undefined) {
            advanceRequested = true;
            loadSlide(still);
        }
    }
});
