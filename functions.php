<?php
/**
 * wpADA Theme Functions and Definitions
 */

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
