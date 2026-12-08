<?php
/**
 * Theme Setup, Supports, Navigation Menus & Body Classes
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inisialisasi dukungan fitur WordPress dan lokasi menu.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Ukuran gambar khusus untuk kartu pelatihan & header detail.
	add_image_size( 'fc-card-thumb', 480, 320, true );
	add_image_size( 'fc-detail-hero', 720, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'fresh-consultant' ),
			'footer'  => __( 'Footer Navigation', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Menentukan apakah halaman saat ini menggunakan navbar transparan di atas hero.
 *
 * @return bool
 */
function fc_is_transparent_header() {
	return is_front_page() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) );
}

/**
 * Menambahkan class konteks layout ke tag <body>.
 *
 * @param array<int, string> $classes Daftar class body.
 * @return array<int, string>
 */
function fc_body_classes( $classes ) {
	if ( fc_is_transparent_header() ) {
		$classes[] = 'fc-has-transparent-header';
	} else {
		$classes[] = 'fc-has-solid-header';
	}

	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );
