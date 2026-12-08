<?php
/**
 * Footer Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main><!-- #fc-main-content -->

<footer class="fc-site-footer" id="fc-site-footer">
	<div class="fc-container fc-footer-bottom">
		<p class="fc-copyright">
			&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php esc_html_e( 'PT FRESH GALANG MANDIRI', 'fresh-consultant' ); ?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
