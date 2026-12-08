<?php
/**
 * Template Part: Kartu Program Pelatihan
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$meta    = fc_get_pelatihan_meta( $post_id );
$thumb   = fc_get_pelatihan_thumb_url( $post_id, 'fc-card-thumb' );

$metode_label = $meta['metode'];
$metode_slug  = sanitize_title( $metode_label );
$badge_text   = $metode_label;
if ( false !== stripos( $metode_label, 'Offline' ) ) {
	$badge_text = 'Offline';
}
?>
<article class="fc-card" data-post-id="<?php echo esc_attr( (string) $post_id ); ?>">
	<a class="fc-card-link" href="<?php the_permalink(); ?>">
		<div class="fc-card-media">
			<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
			<?php if ( '' !== $badge_text ) : ?>
				<span class="fc-card-badge fc-badge-<?php echo esc_attr( $metode_slug ); ?>">
					<?php echo esc_html( $badge_text ); ?>
				</span>
			<?php endif; ?>
		</div>

		<div class="fc-card-body">
			<h3 class="fc-card-title"><?php the_title(); ?></h3>
			<p class="fc-card-meta-line">
				<span><?php echo esc_html( $meta['kategori'] ); ?></span>
				<span class="fc-meta-sep" aria-hidden="true">|</span>
				<span><?php echo esc_html( $meta['lokasi'] ); ?></span>
			</p>
			<?php if ( '' !== $meta['tanggal_display'] ) : ?>
				<p class="fc-card-date">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
						<line x1="16" y1="2" x2="16" y2="6"></line>
						<line x1="8" y1="2" x2="8" y2="6"></line>
						<line x1="3" y1="10" x2="21" y2="10"></line>
					</svg>
					<span><?php echo esc_html( $meta['tanggal_display'] ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</a>
</article>
