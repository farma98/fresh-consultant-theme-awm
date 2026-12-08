<?php
/**
 * Enqueue Stylesheets & Scripts
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan dan memuat CSS serta JavaScript theme.
 */
function fc_enqueue_assets() {
	// Google Fonts: Plus Jakarta Sans untuk heading & UI modern.
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Style header WordPress (style.css).
	wp_enqueue_style(
		'fc-theme-style',
		get_stylesheet_uri(),
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	// Stylesheet utama theme dengan cache-busting berdasarkan waktu modifikasi file.
	$main_css_path = FC_THEME_DIR . '/assets/css/main.css';
	$main_css_ver  = file_exists( $main_css_path ) ? (string) filemtime( $main_css_path ) : FC_THEME_VERSION;

	wp_enqueue_style(
		'fc-main-css',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fc-theme-style' ),
		$main_css_ver
	);

	// Script utama theme di footer.
	$main_js_path = FC_THEME_DIR . '/assets/js/main.js';
	$main_js_ver  = file_exists( $main_js_path ) ? (string) filemtime( $main_js_path ) : FC_THEME_VERSION;

	wp_enqueue_script(
		'fc-main-js',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		$main_js_ver,
		true
	);

	wp_localize_script(
		'fc-main-js',
		'fcThemeConfig',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'homeUrl' => home_url( '/' ),
			'nonce'   => wp_create_nonce( 'fc_ajax_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );
