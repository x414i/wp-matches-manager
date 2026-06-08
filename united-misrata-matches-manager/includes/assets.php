<?php
/**
 * Assets — enqueue frontend CSS and JS.
 *
 * @package UMMM
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue frontend styles and scripts only when the shortcode is present.
 */
function ummm_enqueue_frontend_assets() {
	wp_register_style(
		'ummm-frontend',
		UMMM_PLUGIN_URL . 'frontend/css/frontend-style.css',
		array(),
		UMMM_VERSION
	);
	wp_register_script(
		'ummm-tabs',
		UMMM_PLUGIN_URL . 'frontend/js/tabs.js',
		array(),
		UMMM_VERSION,
		true
	);
	wp_register_script(
		'ummm-modal',
		UMMM_PLUGIN_URL . 'frontend/js/modal.js',
		array(),
		UMMM_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ummm_enqueue_frontend_assets' );
