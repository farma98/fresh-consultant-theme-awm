<?php
/**
 * Main Fallback Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="fc-section">
	<div class="fc-container">
		<?php if ( have_posts() ) : ?>
			<div class="fc-post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'fc-post-item' ); ?>>
						<h2 class="fc-post-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="fc-post-excerpt">
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Belum ada konten yang tersedia.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
