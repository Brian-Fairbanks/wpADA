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
    wp_enqueue_style(
        'wpada-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get( 'Version' )
    );
}
add_action( 'wp_enqueue_scripts', 'wpada_enqueue_assets' );
