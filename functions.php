<?php
/**
 * Fresh Consultant Theme Functions & Definitions
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'FC_THEME_VERSION' ) ) {
	define( 'FC_THEME_VERSION', '1.0.0' );
}

if ( ! defined( 'FC_THEME_DIR' ) ) {
	define( 'FC_THEME_DIR', get_template_directory() );
}

if ( ! defined( 'FC_THEME_URI' ) ) {
	define( 'FC_THEME_URI', get_template_directory_uri() );
}

/**
 * Daftar file modul inti theme yang dimuat secara terstruktur.
 * Modul fitur (CPT, meta box, seeder, AJAX) akan ditambahkan bertahap per tahap pengembangan.
 */
$fc_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/template-helpers.php',
	'/inc/cpt-pelatihan.php',
	'/inc/meta-pelatihan.php',
	'/inc/cpt-pendaftaran.php',
	'/inc/ajax-handlers.php',
	'/inc/seeder.php',
);

foreach ( $fc_includes as $fc_file ) {
	$fc_filepath = FC_THEME_DIR . $fc_file;
	if ( file_exists( $fc_filepath ) ) {
		require_once $fc_filepath;
	}
}
