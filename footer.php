<?php
/**
 * Footer Template (Dark Navy PT Fresh Galang Mandiri)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$daftar_url    = fc_get_pendaftaran_url();
$artikel_url   = fc_get_page_url_by_slug( 'artikel' );
$aktivitas_url = fc_get_page_url_by_slug( 'aktivitas' );
?>
</main><!-- #fc-main-content -->

<footer class="fc-site-footer" id="fc-site-footer">
	<div class="fc-container">
		<div class="fc-footer-grid">
			<!-- Kolom Kiri: Identitas Perusahaan & Sertifikasi -->
			<div class="fc-footer-company" id="tentang-kami">
				<a class="fc-footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Fresh Consultant', 'fresh-consultant' ); ?>">
					<?php fc_render_brand_logo( 'light' ); ?>
				</a>

				<h3 class="fc-footer-company-name">PT FRESH GALANG MANDIRI</h3>

				<p class="fc-footer-address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>

				<div class="fc-footer-badges">
					<div class="fc-badge-group">
						<span class="fc-badge-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<div class="fc-badge-pill-alpk3" title="ALPK3 Indonesia">
							<svg width="112" height="32" viewBox="0 0 112 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="ALPK3 Indonesia">
								<rect width="112" height="32" rx="16" fill="#ffffff"/>
								<circle cx="19" cy="16" r="8.5" fill="#16a34a"/>
								<path d="M19 10.5V21.5M13.5 16H24.5" stroke="#ffffff" stroke-width="2" stroke-linecap="round"/>
								<text x="33" y="15" fill="#0f2744" font-family="'Plus Jakarta Sans', sans-serif" font-size="9" font-weight="800">ALPK3</text>
								<text x="33" y="24" fill="#dc2626" font-family="'Plus Jakarta Sans', sans-serif" font-size="7.5" font-weight="700">INDONESIA</text>
							</svg>
						</div>
					</div>

					<div class="fc-badge-group">
						<span class="fc-badge-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<div class="fc-badge-iso-row">
							<div class="fc-badge-iso" title="ISO 9001:2015">
								<svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="ISO 9001:2015">
									<rect width="36" height="36" rx="6" fill="#ffffff"/>
									<circle cx="18" cy="18" r="13" stroke="#0f2744" stroke-width="1.6"/>
									<text x="18" y="18" text-anchor="middle" fill="#0f2744" font-family="'Plus Jakarta Sans', sans-serif" font-size="7.5" font-weight="800">ISO</text>
									<text x="18" y="25" text-anchor="middle" fill="#16488b" font-family="'Plus Jakarta Sans', sans-serif" font-size="5" font-weight="700">9001:2015</text>
								</svg>
							</div>
							<div class="fc-badge-iso" title="ISO 45001:2018">
								<svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="ISO 45001:2018">
									<rect width="36" height="36" rx="6" fill="#ffffff"/>
									<circle cx="18" cy="18" r="13" stroke="#0f2744" stroke-width="1.6"/>
									<text x="18" y="18" text-anchor="middle" fill="#0f2744" font-family="'Plus Jakarta Sans', sans-serif" font-size="7.5" font-weight="800">ISO</text>
									<text x="18" y="25" text-anchor="middle" fill="#16488b" font-family="'Plus Jakarta Sans', sans-serif" font-size="4.8" font-weight="700">45001:2018</text>
								</svg>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Kolom Tengah: Navigasi -->
			<div class="fc-footer-nav">
				<h4 class="fc-footer-heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'fc-footer-links',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="fc-footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#tentang-kami' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $daftar_url ); ?>"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $artikel_url ); ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
						<li><a href="<?php echo esc_url( $aktivitas_url ); ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Kolom Kanan: Butuh Bantuan -->
			<div class="fc-footer-contact" id="fc-kontak">
				<h4 class="fc-footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h4>
				<ul class="fc-footer-contact-list">
					<li>
						<span class="fc-contact-icon" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
						</span>
						<div>
							<span class="fc-contact-label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
							<a href="tel:+622744221986">(0274) 422-1986</a>
						</div>
					</li>
					<li>
						<span class="fc-contact-icon" aria-hidden="true">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6l-10 7L2 6"/></svg>
						</span>
						<div>
							<span class="fc-contact-label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
							<a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
						</div>
					</li>
				</ul>
			</div>
		</div>

		<div class="fc-footer-bottom">
			<p class="fc-copyright">
				Copyright <?php echo esc_html( date_i18n( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI
			</p>

			<div class="fc-social-links" aria-label="<?php esc_attr_e( 'Media Sosial', 'fresh-consultant' ); ?>">
				<a href="#fc-site-footer" aria-label="LinkedIn" title="LinkedIn">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
				</a>
				<a href="#fc-site-footer" aria-label="Instagram" title="Instagram">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
				</a>
				<a href="#fc-site-footer" aria-label="Facebook" title="Facebook">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
				</a>
				<a href="#fc-site-footer" aria-label="YouTube" title="YouTube">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#061830"/></svg>
				</a>
				<a href="#fc-site-footer" aria-label="TikTok" title="TikTok">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.87a8.16 8.16 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.3z"/></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<!-- Global Toast Notification Container -->
<div class="fc-toast-container" id="fc-toast-container" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>
