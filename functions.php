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

/** Fit the Facebook timeline to its column and the neighboring videos. */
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
    const defaultHeight = Number(frame.height);
    const desktop = window.matchMedia('(min-width: 52rem)');
    const lastVideo = frame.closest('.pfd-social-grid')?.querySelector('.pfd-youtube-video:last-child');

    function resizeFeed() {
        const bounds = container.getBoundingClientRect();
        const width = Math.min(500, Math.floor(bounds.width));
        frame.hidden = width < 180;
        if (frame.hidden) return;

        const height = desktop.matches && lastVideo
            ? Math.max(defaultHeight, Math.floor(lastVideo.getBoundingClientRect().bottom - bounds.top))
            : defaultHeight;
        if (source.searchParams.get('width') === String(width) && frame.height === String(height)) {
            return;
        }

        frame.height = height;
        source.searchParams.set('height', height);
        source.searchParams.set('width', width);
        frame.src = source.href;
    }

    resizeFeed();
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(resizeFeed);
        observer.observe(container);
        if (lastVideo) observer.observe(lastVideo.parentElement);
    } else {
        window.addEventListener('resize', resizeFeed);
    }
});
JS
    );
}
add_action( 'wp_enqueue_scripts', 'wpada_enqueue_facebook_feed' );

function wpada_social_links() {
    return array(
        'facebook'  => array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/PflugervilleFire/' ),
        'linkedin'  => array( 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/25066163/' ),
        'youtube'   => array( 'label' => 'YouTube', 'url' => 'https://www.youtube.com/channel/UCLwNyDBFjFOg-N0TdP-3SCw/videos' ),
        'instagram' => array( 'label' => 'Instagram', 'url' => 'https://www.instagram.com/pflugervillefiredepartment/' ),
        'nextdoor'  => array( 'label' => 'Nextdoor', 'url' => 'https://nextdoor.com/agency-detail/tx/pflugerville/pflugerville-area-fire-department-1/' ),
    );
}

/** Return the newest videos from the district's public YouTube feed. */
function wpada_recent_youtube_videos() {
    $feed_url = 'https://www.youtube.com/feeds/videos.xml?channel_id=UCLwNyDBFjFOg-N0TdP-3SCw';
    $retry_key = 'wpada_youtube_feed_unavailable';
    if ( get_transient( $retry_key ) ) {
        return array();
    }

    require_once ABSPATH . WPINC . '/feed.php';

    $cache_lifetime = static function ( $lifetime, $url ) use ( $feed_url ) {
        return $feed_url === $url ? 30 * MINUTE_IN_SECONDS : $lifetime;
    };
    $feed_options = static function ( $feed, $url ) use ( $feed_url ) {
        if ( $feed_url === $url ) {
            $feed->enable_order_by_date( false );
        }
    };
    $request_args = static function ( $args, $url ) use ( $feed_url ) {
        if ( $feed_url === $url ) {
            $args['timeout'] = 3;
        }
        return $args;
    };

    add_filter( 'wp_feed_cache_transient_lifetime', $cache_lifetime, 10, 2 );
    add_action( 'wp_feed_options', $feed_options, 10, 2 );
    add_filter( 'http_request_args', $request_args, 10, 2 );
    $feed = fetch_feed( $feed_url );
    remove_filter( 'http_request_args', $request_args, 10 );
    remove_action( 'wp_feed_options', $feed_options, 10 );
    remove_filter( 'wp_feed_cache_transient_lifetime', $cache_lifetime, 10 );

    if ( is_wp_error( $feed ) ) {
        set_transient( $retry_key, true, 5 * MINUTE_IN_SECONDS );
        return array();
    }

    $videos = array();
    foreach ( $feed->get_items() as $item ) {
        $title = trim( wp_strip_all_tags( html_entity_decode( (string) $item->get_title(), ENT_QUOTES, 'UTF-8' ) ) );
        if ( '' === $title || ! preg_match( '/\Ayt:video:([A-Za-z0-9_-]{11})\z/', (string) $item->get_id(), $match ) ) {
            continue;
        }
        $videos[ $match[1] ] = $title;
        if ( 2 === count( $videos ) ) {
            break;
        }
    }
    return $videos;
}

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
