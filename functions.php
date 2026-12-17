<?php
/**
 * wpADA Theme Functions and Definitions
 */

require_once __DIR__ . '/parts/hero-media.php';

if ( ! function_exists( 'wpada_setup' ) ) {
    function wpada_setup() {
        // Support editor styles so Site Editor previews match front-end CSS
        add_theme_support( 'editor-styles' );
        add_editor_style( 'style.css' );
    }
}
add_action( 'after_setup_theme', 'wpada_setup' );

/**
 * Enqueue the front-end stylesheet.
 */
function wpada_enqueue_assets() {
    // Serve the theme CSS with the page when the host blocks direct theme file requests.
    $stylesheet = file_get_contents( get_theme_file_path( 'style.css' ) );
    if ( false === $stylesheet ) {
        return;
    }

    wp_register_style( 'wpada-style', false );
    wp_enqueue_style( 'wpada-style' );
    wp_add_inline_style( 'wpada-style', $stylesheet );
}
add_action( 'wp_enqueue_scripts', 'wpada_enqueue_assets' );

function wpada_enqueue_hero_slideshow() {
    if ( ! is_front_page() || ! wpada_hero_slides() ) {
        return;
    }

    $framing = file_get_contents( get_theme_file_path( 'assets/js/hero-framing.js' ) );
    $script = file_get_contents( get_theme_file_path( 'assets/js/hero-slideshow.js' ) );
    if ( false === $framing || false === $script ) {
        return;
    }

    wp_register_script( 'wpada-hero-slideshow', false, array(), null, true );
    wp_enqueue_script( 'wpada-hero-slideshow' );
    wp_add_inline_script( 'wpada-hero-slideshow', $framing . "\n" . $script );
}
add_action( 'wp_enqueue_scripts', 'wpada_enqueue_hero_slideshow' );

/** Ask Facebook to render the timeline at its actual available width. */
function wpada_enqueue_facebook_feed() {
    if ( ! is_front_page() ) {
        return;
    }

    wp_register_script( 'wpada-facebook-feed', false, array(), null, true );
    wp_enqueue_script( 'wpada-facebook-feed' );
    wp_add_inline_script( 'wpada-facebook-feed', <<<'JS'
document.querySelectorAll('[data-pfd-facebook-src]').forEach((frame) => {
    const container = frame.parentElement;
    const source = new URL(frame.dataset.pfdFacebookSrc);

    function resizeFeed() {
        const width = Math.min(500, Math.floor(container.getBoundingClientRect().width));
        frame.hidden = width < 180;
        if (frame.hidden || source.searchParams.get('width') === String(width)) {
            return;
        }

        source.searchParams.set('width', width);
        frame.src = source.href;
    }

    resizeFeed();
    if ('ResizeObserver' in window) {
        new ResizeObserver(resizeFeed).observe(container);
    }
});
JS
    );
}
add_action( 'wp_enqueue_scripts', 'wpada_enqueue_facebook_feed' );

/**
 * Read a bundled WebP for use on hosts that block direct theme file requests.
 */
function wpada_image_data_uri( $filename ) {
    $path = get_theme_file_path( 'assets/images/' . $filename );
    if ( ! is_readable( $path ) ) {
        return '';
    }

    $image = file_get_contents( $path );
    return false === $image ? '' : 'data:image/webp;base64,' . base64_encode( $image );
}

/**
 * Find the permalink for a public, unrestricted page at the specified path.
 */
function wpada_public_page_url( $path ) {
    $page = get_page_by_path( $path, OBJECT, array( 'page' ) );
    if ( ! $page || ! is_post_publicly_viewable( $page ) || '' !== $page->post_password ) {
        return '';
    }

    return get_permalink( $page ) ?: '';
}

/**
 * Let the core skip link move focus to the main landmark.
 */
function wpada_focusable_main( $content, $block ) {
    $attributes = $block['attrs'] ?? array();
    if ( 'main' !== ( $attributes['tagName'] ?? '' ) || 'primary' !== ( $attributes['anchor'] ?? '' ) ) {
        return $content;
    }

    $html = new WP_HTML_Tag_Processor( $content );
    if ( $html->next_tag( 'MAIN' ) ) {
        $html->set_attribute( 'tabindex', '-1' );
    }

    return $html->get_updated_html();
}
add_filter( 'render_block_core/group', 'wpada_focusable_main', 10, 2 );

/**
 * Give the Navigation block list items when core wraps its Page List in a second list.
 */
function wpada_navigation_page_items( $content, $block, $instance ) {
    if ( ! array_key_exists( 'showSubmenuIcon', $instance->context ) ) {
        return $content;
    }

    return preg_replace( '/\A\s*<ul\b[^>]*>(.*)<\/ul>\s*\z/s', '$1', $content ) ?? $content;
}
add_filter( 'render_block_core/page-list', 'wpada_navigation_page_items', 10, 3 );
