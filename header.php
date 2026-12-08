<?php
/**
 * Header Template (Transparent Hero & Solid White Variants + Mobile Drawer + Search Modal)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_transparent = fc_is_transparent_header();
$header_class   = $is_transparent ? 'fc-site-header is-transparent' : 'fc-site-header is-solid';
$catalog_url     = fc_get_catalog_url();
$daftar_url      = fc_get_pendaftaran_url();
$artikel_url     = fc_get_page_url_by_slug( 'artikel' );
$aktivitas_url   = fc_get_page_url_by_slug( 'aktivitas' );
$sertifikasi_url = get_term_link( 'sertifikasi', 'jenis_sertifikasi' );
$non_sert_url   = get_term_link( 'non-sertifikasi', 'jenis_sertifikasi' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#fc-main-content">
	<?php esc_html_e( 'Langsung ke konten utama', 'fresh-consultant' ); ?>
</a>

<header class="<?php echo esc_attr( $header_class ); ?>" id="fc-site-header" data-transparent="<?php echo $is_transparent ? '1' : '0'; ?>">
	<div class="fc-container fc-header-inner">
		<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Fresh Consultant Beranda', 'fresh-consultant' ); ?>">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<span class="fc-brand-logo-light"><?php fc_render_brand_logo( 'light' ); ?></span>
				<span class="fc-brand-logo-dark"><?php fc_render_brand_logo( 'dark' ); ?></span>
				<?php
			}
			?>
		</a>

		<nav class="fc-nav-desktop" aria-label="<?php esc_attr_e( 'Menu Utama', 'fresh-consultant' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'fc-nav-list',
						'depth'          => 2,
					)
				);
			} else {
				?>
				<ul class="fc-nav-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
					<li class="menu-item-has-children fc-has-dropdown">
						<a href="<?php echo esc_url( $catalog_url ); ?>" class="<?php echo ( is_singular( 'pelatihan' ) || is_post_type_archive( 'pelatihan' ) || is_tax() ) ? 'is-active' : ''; ?>">
							<?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?>
							<svg class="fc-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
						</a>
						<ul class="sub-menu">
							<li><a href="<?php echo esc_url( home_url( '/#katalog-pelatihan' ) ); ?>"><?php esc_html_e( 'Semua Program Pelatihan', 'fresh-consultant' ); ?></a></li>
							<?php if ( ! is_wp_error( $sertifikasi_url ) ) : ?>
								<li><a href="<?php echo esc_url( $sertifikasi_url ); ?>"><?php esc_html_e( 'Program Sertifikasi', 'fresh-consultant' ); ?></a></li>
							<?php endif; ?>
							<?php if ( ! is_wp_error( $non_sert_url ) ) : ?>
								<li><a href="<?php echo esc_url( $non_sert_url ); ?>"><?php esc_html_e( 'Program Non Sertifikasi', 'fresh-consultant' ); ?></a></li>
							<?php endif; ?>
							<li><a href="<?php echo esc_url( $daftar_url ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></a></li>
						</ul>
					</li>
					<li><a href="<?php echo esc_url( $artikel_url ); ?>" class="<?php echo is_page( 'artikel' ) ? 'is-active' : ''; ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
					<li><a href="<?php echo esc_url( $aktivitas_url ); ?>" class="<?php echo is_page( 'aktivitas' ) ? 'is-active' : ''; ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
					<li><a href="#fc-kontak"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="fc-header-actions">
			<button type="button" class="fc-icon-btn fc-search-trigger" id="fc-search-trigger" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>" aria-expanded="false" aria-controls="fc-search-modal">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="11" cy="11" r="8"></circle>
					<path d="M21 21l-4.35-4.35"></path>
				</svg>
			</button>

			<a class="fc-btn fc-btn-primary fc-header-cta" href="<?php echo esc_url( $daftar_url ); ?>">
				<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
			</a>

			<button type="button" class="fc-mobile-toggle" id="fc-mobile-toggle" aria-label="<?php esc_attr_e( 'Buka menu navigasi', 'fresh-consultant' ); ?>" aria-expanded="false" aria-controls="fc-mobile-drawer">
				<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
					<line x1="3" y1="6" x2="21" y2="6"></line>
					<line x1="3" y1="12" x2="21" y2="12"></line>
					<line x1="3" y1="18" x2="21" y2="18"></line>
				</svg>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Navigation Drawer -->
<div class="fc-drawer-backdrop" id="fc-drawer-backdrop" hidden></div>
<aside class="fc-mobile-drawer" id="fc-mobile-drawer" aria-hidden="true" aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'fresh-consultant' ); ?>">
	<div class="fc-drawer-header">
		<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php fc_render_brand_logo( 'dark' ); ?>
		</a>
		<button type="button" class="fc-drawer-close" id="fc-drawer-close" aria-label="<?php esc_attr_e( 'Tutup menu', 'fresh-consultant' ); ?>">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
	</div>

	<div class="fc-drawer-body">
		<form class="fc-drawer-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari pelatihan...', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="pelatihan">
			<button type="submit" aria-label="<?php esc_attr_e( 'Cari', 'fresh-consultant' ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
			</button>
		</form>

		<ul class="fc-mobile-nav-list">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
			<li class="fc-mobile-accordion">
				<button type="button" class="fc-mobile-sub-toggle" aria-expanded="true">
					<span><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></span>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
				</button>
				<ul class="fc-mobile-submenu">
					<li><a href="<?php echo esc_url( home_url( '/#katalog-pelatihan' ) ); ?>"><?php esc_html_e( 'Semua Program Pelatihan', 'fresh-consultant' ); ?></a></li>
					<?php if ( ! is_wp_error( $sertifikasi_url ) ) : ?>
						<li><a href="<?php echo esc_url( $sertifikasi_url ); ?>"><?php esc_html_e( 'Program Sertifikasi', 'fresh-consultant' ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! is_wp_error( $non_sert_url ) ) : ?>
						<li><a href="<?php echo esc_url( $non_sert_url ); ?>"><?php esc_html_e( 'Program Non Sertifikasi', 'fresh-consultant' ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( $daftar_url ); ?>"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></a></li>
				</ul>
			</li>
			<li><a href="<?php echo esc_url( $artikel_url ); ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
			<li><a href="<?php echo esc_url( $aktivitas_url ); ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
			<li><a href="#fc-kontak"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
		</ul>

		<div class="fc-drawer-cta">
			<a class="fc-btn fc-btn-primary fc-btn-block" href="<?php echo esc_url( $daftar_url ); ?>">
				<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
			</a>
		</div>
	</div>
</aside>

<!-- Quick Search Modal -->
<div class="fc-search-modal" id="fc-search-modal" hidden role="dialog" aria-modal="true" aria-labelledby="fc-search-modal-title">
	<div class="fc-search-modal-backdrop" id="fc-search-modal-backdrop"></div>
	<div class="fc-search-modal-box">
		<div class="fc-search-modal-head">
			<h2 id="fc-search-modal-title"><?php esc_html_e( 'Cari Program Pelatihan', 'fresh-consultant' ); ?></h2>
			<button type="button" class="fc-drawer-close" id="fc-search-close" aria-label="<?php esc_attr_e( 'Tutup pencarian', 'fresh-consultant' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
		</div>
		<form class="fc-search-modal-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
			<input type="search" id="fc-modal-search-input" name="s" placeholder="<?php esc_attr_e( 'Ketik nama pelatihan, mis. Ahli K3 Umum, TKBT...', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<input type="hidden" name="post_type" value="pelatihan">
			<button type="submit" class="fc-btn fc-btn-primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
		</form>
	</div>
</div>

<main id="fc-main-content" class="fc-site-main">
