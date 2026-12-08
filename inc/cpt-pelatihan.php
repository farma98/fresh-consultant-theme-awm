<?php
/**
 * Custom Post Type: Pelatihan & Taxonomies
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan CPT `pelatihan` dan 4 taxonomy pendukung.
 */
function fc_register_pelatihan_cpt_and_taxonomies() {
	$labels = array(
		'name'                  => _x( 'Program Pelatihan', 'Post type general name', 'fresh-consultant' ),
		'singular_name'         => _x( 'Pelatihan', 'Post type singular name', 'fresh-consultant' ),
		'menu_name'             => _x( 'Pelatihan', 'Admin Menu text', 'fresh-consultant' ),
		'name_admin_bar'        => _x( 'Pelatihan', 'Add New on Toolbar', 'fresh-consultant' ),
		'add_new'               => __( 'Tambah Pelatihan', 'fresh-consultant' ),
		'add_new_item'          => __( 'Tambah Program Pelatihan', 'fresh-consultant' ),
		'new_item'              => __( 'Pelatihan Baru', 'fresh-consultant' ),
		'edit_item'             => __( 'Edit Pelatihan', 'fresh-consultant' ),
		'view_item'             => __( 'Lihat Pelatihan', 'fresh-consultant' ),
		'all_items'             => __( 'Semua Pelatihan', 'fresh-consultant' ),
		'search_items'          => __( 'Cari Pelatihan', 'fresh-consultant' ),
		'not_found'             => __( 'Pelatihan tidak ditemukan.', 'fresh-consultant' ),
		'not_found_in_trash'    => __( 'Tidak ada pelatihan di tempat sampah.', 'fresh-consultant' ),
		'featured_image'        => __( 'Gambar Pelatihan', 'fresh-consultant' ),
		'set_featured_image'    => __( 'Atur gambar pelatihan', 'fresh-consultant' ),
		'remove_featured_image' => __( 'Hapus gambar pelatihan', 'fresh-consultant' ),
	);

	register_post_type(
		'pelatihan',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'       => true,
		)
	);

	$taxonomies = array(
		'kategori_pelatihan' => array(
			'singular' => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'slug'     => 'kategori-pelatihan',
		),
		'metode_pelatihan'   => array(
			'singular' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'slug'     => 'metode-pelatihan',
		),
		'jenis_sertifikasi'  => array(
			'singular' => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'plural'   => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'slug'     => 'jenis-sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'singular' => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'plural'   => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'slug'     => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $tax_key => $tax_config ) {
		register_taxonomy(
			$tax_key,
			array( 'pelatihan' ),
			array(
				'hierarchical'      => true,
				'labels'            => array(
					'name'          => $tax_config['plural'],
					'singular_name' => $tax_config['singular'],
					'search_items'  => sprintf( __( 'Cari %s', 'fresh-consultant' ), $tax_config['plural'] ),
					'all_items'     => sprintf( __( 'Semua %s', 'fresh-consultant' ), $tax_config['plural'] ),
					'edit_item'     => sprintf( __( 'Edit %s', 'fresh-consultant' ), $tax_config['singular'] ),
					'update_item'   => sprintf( __( 'Perbarui %s', 'fresh-consultant' ), $tax_config['singular'] ),
					'add_new_item'  => sprintf( __( 'Tambah %s', 'fresh-consultant' ), $tax_config['singular'] ),
					'new_item_name' => sprintf( __( 'Nama %s Baru', 'fresh-consultant' ), $tax_config['singular'] ),
					'menu_name'     => $tax_config['plural'],
				),
				'show_ui'           => true,
				'show_admin_column' => true,
				'query_var'         => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => $tax_config['slug'],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'fc_register_pelatihan_cpt_and_taxonomies' );

/**
 * Mengambil label term pertama dari taxonomy tertentu untuk sebuah post pelatihan.
 *
 * @param int    $post_id  ID post pelatihan.
 * @param string $taxonomy Nama taxonomy.
 * @param string $fallback Nilai default jika kosong.
 * @return string
 */
function fc_get_first_term_name( $post_id, $taxonomy, $fallback = '' ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return $fallback;
	}

	return $terms[0]->name;
}

/**
 * Mengambil seluruh metadata terstruktur dari post pelatihan.
 *
 * @param int $post_id ID post pelatihan.
 * @return array<string, mixed>
 */
function fc_get_pelatihan_meta( $post_id ) {
	$modul_groups = get_post_meta( $post_id, '_fc_modul_groups', true );
	$persyaratan  = get_post_meta( $post_id, '_fc_persyaratan', true );
	$fasilitas    = get_post_meta( $post_id, '_fc_fasilitas', true );
	$methods      = get_post_meta( $post_id, '_fc_training_methods', true );
	$jadwal_list  = get_post_meta( $post_id, '_fc_jadwal_list', true );

	return array(
		'cert_badge'       => (string) get_post_meta( $post_id, '_fc_cert_badge', true ),
		'tanggal_display'  => (string) get_post_meta( $post_id, '_fc_tanggal_display', true ),
		'tanggal_start'    => (string) get_post_meta( $post_id, '_fc_tanggal_start', true ),
		'kategori'         => fc_get_first_term_name( $post_id, 'kategori_pelatihan', 'K3 & Safety' ),
		'metode'           => fc_get_first_term_name( $post_id, 'metode_pelatihan', 'Online' ),
		'sertifikasi'      => fc_get_first_term_name( $post_id, 'jenis_sertifikasi', 'Sertifikasi' ),
		'lokasi'           => fc_get_first_term_name( $post_id, 'lokasi_pelatihan', 'Yogyakarta' ),
		'modul_groups'     => is_array( $modul_groups ) ? $modul_groups : array(),
		'persyaratan'      => is_array( $persyaratan ) ? $persyaratan : array(),
		'fasilitas'        => is_array( $fasilitas ) ? $fasilitas : array(),
		'training_methods' => is_array( $methods ) ? $methods : array(),
		'jadwal_list'      => is_array( $jadwal_list ) ? $jadwal_list : array(),
	);
}

/**
 * Mengambil URL thumbnail pelatihan dengan fallback ke aset lokal theme.
 *
 * @param int    $post_id ID post pelatihan.
 * @param string $size    Ukuran gambar WordPress.
 * @return string
 */
function fc_get_pelatihan_thumb_url( $post_id, $size = 'fc-card-thumb' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$thumb_url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $thumb_url ) {
			return $thumb_url;
		}
	}

	$variant = ( (int) $post_id % 3 ) + 1;
	$local   = FC_THEME_DIR . '/assets/images/training-placeholder-' . $variant . '.svg';
	if ( file_exists( $local ) ) {
		return FC_THEME_URI . '/assets/images/training-placeholder-' . $variant . '.svg';
	}

	return FC_THEME_URI . '/assets/images/training-placeholder-1.svg';
}
