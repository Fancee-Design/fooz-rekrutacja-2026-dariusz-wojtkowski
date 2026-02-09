<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fooz_enqueue_styles() {
    // Parent theme
    wp_enqueue_style(
        'twentytwentyfive-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'twentytwentyfive' )->get( 'Version' )
    );

    // Child theme style.css (header only)
    wp_enqueue_style(
        'fooz-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'twentytwentyfive-style' ),
        wp_get_theme()->get( 'Version' )
    );

    // Custom styles
    wp_enqueue_style(
        'fooz-custom',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        array( 'fooz-child-style' ),
        '1.0.6'
    );
}
add_action( 'wp_enqueue_scripts', 'fooz_enqueue_styles' );