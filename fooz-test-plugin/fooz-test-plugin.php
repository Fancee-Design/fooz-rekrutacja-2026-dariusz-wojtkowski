<?php
/**
 * Plugin Name: Fooz Test Plugin
 * Description: Custom Books CPT, FAQ Blocks & AJAX functionality
 * Version: 0.1.6
 * Author: Fancee.Design - Dariusz Wojtkowski
 * Text Domain: fooz-test-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FOOZ_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FOOZ_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once FOOZ_PLUGIN_DIR . 'includes/class-fooz-cpt.php';
require_once FOOZ_PLUGIN_DIR . 'includes/class-fooz-ajax.php';
require_once FOOZ_PLUGIN_DIR . 'includes/class-fooz-blocks.php';

function fooz_plugin_init() {
    Fooz_CPT::init();
    Fooz_Ajax::init();
    Fooz_Blocks::init();
}
add_action( 'plugins_loaded', 'fooz_plugin_init' );

function fooz_plugin_scripts() {
    wp_enqueue_script(
        'fooz-scripts',
        FOOZ_PLUGIN_URL . 'assets/js/scripts.js',
        array(),
        '1.0.6', 
        true
    );

    wp_localize_script(
        'fooz-scripts',
        'foozAjax',
        array(
            'url'   => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'fooz_ajax_nonce' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'fooz_plugin_scripts' );
