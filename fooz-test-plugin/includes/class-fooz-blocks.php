<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Fooz_Blocks {
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_blocks' ) );
	}

	public static function register_blocks() {
		wp_register_script(
			'fooz-faq-accordion-editor-script',
			FOOZ_PLUGIN_URL . 'blocks/faq-accordion/index.js',
			array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n', 'wp-block-editor' ),
			'1.0.0',
			true
		);

		wp_register_style(
			'fooz-faq-accordion-style',
			FOOZ_PLUGIN_URL . 'blocks/faq-accordion/style.css',
			array(),
			'1.0.0'
		);

		wp_register_style(
			'fooz-faq-accordion-editor-style',
			FOOZ_PLUGIN_URL . 'blocks/faq-accordion/editor.css',
			array( 'wp-edit-blocks' ),
			'1.0.0'
		);

		register_block_type(
			FOOZ_PLUGIN_DIR . 'blocks/faq-accordion',
			array(
				'editor_script' => 'fooz-faq-accordion-editor-script',
				'style'         => 'fooz-faq-accordion-style',
				'editor_style'  => 'fooz-faq-accordion-editor-style',
			)
		);

		register_block_type(
			FOOZ_PLUGIN_DIR . 'blocks/faq-accordion/item',
			array(
				'editor_script' => 'fooz-faq-accordion-editor-script',
				'style'         => 'fooz-faq-accordion-style',
				'editor_style'  => 'fooz-faq-accordion-editor-style',
			)
		);
	}
}
