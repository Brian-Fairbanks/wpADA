function wpadaFrameHeroImage(layer, image, framing) {
    const { clientWidth: width, clientHeight: height } = layer;
    if (!width || !height || !image.naturalWidth || !image.naturalHeight) return;

    const view = layer.ownerDocument.defaultView;
    const mobile = view.matchMedia('(max-width: 52rem)').matches;
    const frames = mobile ? framing.mobile ?? framing : framing;
    const anchorX = mobile ? width / 2 : width * 0.67;
    const cover = Math.max(width / image.naturalWidth, height / image.naturalHeight);
    const imageWidth = image.naturalWidth * cover;
    const imageHeight = image.naturalHeight * cover;

    function transform({ x, y, zoom }) {
        const scaledWidth = imageWidth * zoom;
        const scaledHeight = imageHeight * zoom;
        const left = Math.min(0, Math.max(width - scaledWidth, anchorX - scaledWidth * x / 100));
        const top = Math.min(0, Math.max(height - scaledHeight, height / 2 - scaledHeight * y / 100));
        return `translate(${left}px, ${top}px) scale(${zoom})`;
    }

    image.style.width = `${imageWidth}px`;
    image.style.height = `${imageHeight}px`;
    layer.style.setProperty('--pfd-hero-start', transform(frames.start));
    layer.style.setProperty('--pfd-hero-end', transform(frames.end ?? frames.start));
}
