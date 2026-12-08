<?php
/**
 * 404 Not Found Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="fc-section fc-not-found">
	<div class="fc-container">
		<h1><?php esc_html_e( 'Halaman Tidak Ditemukan', 'fresh-consultant' ); ?></h1>
		<p><?php esc_html_e( 'Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.', 'fresh-consultant' ); ?></p>
		<a class="fc-btn fc-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?>
		</a>
	</div>
</section>

<?php
get_footer();
