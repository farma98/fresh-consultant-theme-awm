<?php
/**
 * Template Helpers: Logo SVG, Ikon UI, dan Navigasi Fallback
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render logo Fresh Consultant (varian light untuk background gelap, dark untuk background putih).
 *
 * @param string $variant 'light' atau 'dark'.
 */
function fc_render_brand_logo( $variant = 'dark' ) {
	$text_color = ( 'light' === $variant ) ? '#ffffff' : '#0f2744';
	$ring_color = ( 'light' === $variant ) ? 'rgba(255,255,255,0.85)' : '#1d56a5';
	?>
	<span class="fc-logo-svg fc-logo-<?php echo esc_attr( $variant ); ?>" aria-hidden="true">
		<svg width="152" height="44" viewBox="0 0 152 44" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M18 33C11 26 11 14 22 9C33 4 50 7 58 14" stroke="<?php echo esc_attr( $ring_color ); ?>" stroke-width="1.6" stroke-linecap="round"/>
			<path d="M118 11C128 16 130 27 120 34C110 40 92 40 78 36" stroke="<?php echo esc_attr( $ring_color ); ?>" stroke-width="1.6" stroke-linecap="round"/>
			<text x="72" y="21" text-anchor="middle" fill="<?php echo esc_attr( $text_color ); ?>" font-family="Georgia, 'Times New Roman', serif" font-size="16" font-weight="700" letter-spacing="1.2">FRESH</text>
			<text x="72" y="34" text-anchor="middle" fill="<?php echo esc_attr( $text_color ); ?>" font-family="'Plus Jakarta Sans', sans-serif" font-size="11.5" font-weight="700" letter-spacing="0.8">Consultant</text>
		</svg>
	</span>
	<?php
}

/**
 * Mengembalikan URL halaman berdasarkan slug dengan fallback home_url.
 *
 * @param string $slug Slug halaman WordPress.
 * @return string
 */
function fc_get_page_url_by_slug( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}

	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Mengembalikan URL halaman pendaftaran multi-step.
 *
 * @param int $pelatihan_id Opsional ID pelatihan untuk auto-prefill.
 * @return string
 */
function fc_get_pendaftaran_url( $pelatihan_id = 0 ) {
	$base = fc_get_page_url_by_slug( 'pendaftaran' );

	if ( $pelatihan_id > 0 ) {
		return add_query_arg( 'pelatihan_id', (int) $pelatihan_id, $base );
	}

	return $base;
}

/**
 * Mengembalikan URL arsip katalog pelatihan.
 *
 * @return string
 */
function fc_get_catalog_url() {
	$archive = get_post_type_archive_link( 'pelatihan' );
	return $archive ? $archive : home_url( '/' );
}
