<?php
/**
 * Single Pelatihan Template (Design 1.2)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$meta       = fc_get_pelatihan_meta( $post_id );
	$thumb_url  = fc_get_pelatihan_thumb_url( $post_id, 'fc-detail-hero' );
	$daftar_url = fc_get_pendaftaran_url( $post_id );

	// Query 3 pelatihan terkait berdasarkan kategori yang sama.
	$cat_terms    = get_the_terms( $post_id, 'kategori_pelatihan' );
	$related_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'orderby'        => 'rand',
	);
	if ( ! is_wp_error( $cat_terms ) && ! empty( $cat_terms ) ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'term_id',
				'terms'    => wp_list_pluck( $cat_terms, 'term_id' ),
			),
		);
	}
	$related_query = new WP_Query( $related_args );
	if ( $related_query->post_count < 3 ) {
		$related_query = new WP_Query(
			array(
				'post_type'      => 'pelatihan',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'post__not_in'   => array( $post_id ),
			)
		);
	}
	?>

	<!-- HEADER SPLIT -->
	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero-grid">
			<div class="fc-detail-hero-left">
				<h1 class="fc-detail-title"><?php the_title(); ?></h1>

				<?php if ( '' !== $meta['cert_badge'] ) : ?>
					<div class="fc-cert-pill">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
							<circle cx="12" cy="12" r="9"></circle>
							<path d="M9 12l2 2 4-4"></path>
						</svg>
						<span><?php echo esc_html( $meta['cert_badge'] ); ?></span>
					</div>
				<?php endif; ?>

				<div class="fc-detail-hero-actions">
					<a class="fc-btn fc-btn-primary" href="<?php echo esc_url( $daftar_url ); ?>">
						<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>

			<div class="fc-detail-hero-right">
				<div class="fc-detail-thumb-card">
					<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" />
				</div>
			</div>
		</div>
	</section>

	<!-- INFO BAR -->
	<section class="fc-detail-infobar" aria-label="<?php esc_attr_e( 'Ringkasan Informasi Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container fc-infobar-grid">
			<div class="fc-infobar-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
					<rect x="3" y="4" width="18" height="18" rx="2"></rect>
					<line x1="16" y1="2" x2="16" y2="6"></line>
					<line x1="8" y1="2" x2="8" y2="6"></line>
					<line x1="3" y1="10" x2="21" y2="10"></line>
				</svg>
				<span><?php echo esc_html( '' !== $meta['tanggal_display'] ? $meta['tanggal_display'] : __( 'Jadwal Fleksibel', 'fresh-consultant' ) ); ?></span>
			</div>

			<div class="fc-infobar-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
					<rect x="2" y="3" width="20" height="14" rx="2"></rect>
					<line x1="8" y1="21" x2="16" y2="21"></line>
					<line x1="12" y1="17" x2="12" y2="21"></line>
				</svg>
				<span><?php echo esc_html( $meta['metode'] ); ?></span>
			</div>

			<div class="fc-infobar-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
					<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
					<circle cx="12" cy="10" r="3"></circle>
				</svg>
				<span><?php echo esc_html( $meta['lokasi'] ); ?></span>
			</div>
		</div>
	</section>

	<!-- STICKY ANCHOR TABS -->
	<nav class="fc-detail-tabs" id="fc-detail-tabs" aria-label="<?php esc_attr_e( 'Navigasi Bagian Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container fc-tabs-scroll">
			<a href="#sec-overview" class="fc-tab-link is-active"><?php esc_html_e( 'Overview', 'fresh-consultant' ); ?></a>
			<a href="#sec-kurikulum" class="fc-tab-link"><?php esc_html_e( 'Kurikulum', 'fresh-consultant' ); ?></a>
			<a href="#sec-persyaratan" class="fc-tab-link"><?php esc_html_e( 'Persyaratan', 'fresh-consultant' ); ?></a>
			<a href="#sec-fasilitas" class="fc-tab-link"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></a>
			<a href="#sec-method" class="fc-tab-link"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></a>
			<a href="#sec-jadwal" class="fc-tab-link"><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></a>
		</div>
	</nav>

	<!-- KONTEN DETAIL + STICKY SIDEBAR FORM -->
	<section class="fc-detail-body">
		<div class="fc-container fc-detail-layout">
			<!-- Kolom Kiri: Konten Pelatihan -->
			<div class="fc-detail-main">
				<div class="fc-detail-block" id="sec-overview">
					<h2><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-prose">
						<?php the_content(); ?>
					</div>
				</div>

				<?php if ( ! empty( $meta['modul_groups'] ) ) : ?>
					<div class="fc-detail-block" id="sec-kurikulum">
						<h2><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<div class="fc-accordion-list">
							<?php foreach ( $meta['modul_groups'] as $idx => $group ) : ?>
								<div class="fc-accordion-item is-open">
									<button type="button" class="fc-accordion-trigger" aria-expanded="true" aria-controls="fc-modul-panel-<?php echo esc_attr( (string) $idx ); ?>">
										<span><?php echo esc_html( $group['title'] ); ?></span>
										<svg class="fc-accordion-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 15l-6-6-6 6"/></svg>
									</button>
									<div class="fc-accordion-panel" id="fc-modul-panel-<?php echo esc_attr( (string) $idx ); ?>">
										<ul class="fc-check-list">
											<?php foreach ( $group['items'] as $item_text ) : ?>
												<li>
													<svg class="fc-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
													<span><?php echo esc_html( $item_text ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $meta['persyaratan'] ) ) : ?>
					<div class="fc-detail-block" id="sec-persyaratan">
						<h2><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $meta['persyaratan'] as $item_text ) : ?>
									<li>
										<svg class="fc-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
										<span><?php echo esc_html( $item_text ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $meta['fasilitas'] ) ) : ?>
					<div class="fc-detail-block" id="sec-fasilitas">
						<h2><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $meta['fasilitas'] as $item_text ) : ?>
									<li>
										<svg class="fc-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
										<span><?php echo esc_html( $item_text ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $meta['training_methods'] ) ) : ?>
					<div class="fc-detail-block" id="sec-method">
						<h2><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $meta['training_methods'] as $item_text ) : ?>
									<li>
										<svg class="fc-check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
										<span><?php echo esc_html( $item_text ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $meta['jadwal_list'] ) ) : ?>
					<div class="fc-detail-block" id="sec-jadwal">
						<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<div class="fc-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
										<th><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
										<th><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $meta['jadwal_list'] as $jadwal ) : ?>
										<tr>
											<td><strong><?php echo esc_html( $jadwal['tanggal'] ); ?></strong></td>
											<td><?php echo esc_html( $jadwal['tempat'] ); ?></td>
											<td><?php echo esc_html( $jadwal['kota'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Kolom Kanan: Sticky Quick Registration Form -->
			<aside class="fc-detail-sidebar">
				<div class="fc-quick-form-card">
					<form id="fc-quick-reg-form" class="fc-quick-form" novalidate>
						<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $post_id ); ?>" />
						<input type="hidden" name="source" value="Quick Form" />

						<div class="fc-form-alert" id="fc-quick-form-alert" hidden></div>

						<div class="fc-form-group">
							<label for="fc_quick_nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="text" id="fc_quick_nama" name="nama" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="nama"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc_quick_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="text" id="fc_quick_perusahaan" name="perusahaan" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="perusahaan"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc_quick_email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="email" id="fc_quick_email" name="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="email"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc_quick_hp"><?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="tel" id="fc_quick_hp" name="hp" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="hp"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc_quick_judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="text" id="fc_quick_judul" name="judul_pelatihan" value="<?php echo esc_attr( get_the_title() ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="judul_pelatihan"></span>
						</div>

						<div class="fc-form-group">
							<label for="fc_quick_pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
							<input type="text" id="fc_quick_pesan" name="pesan" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" required />
							<span class="fc-field-error" data-error-for="pesan"></span>
						</div>

						<button type="submit" class="fc-btn fc-btn-primary fc-btn-block" id="fc-quick-submit-btn">
							<span class="fc-btn-label"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></span>
						</button>
					</form>
				</div>
			</aside>
		</div>
	</section>

	<!-- PELATIHAN TERKAIT -->
	<?php if ( $related_query->have_posts() ) : ?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-section-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
				<div class="fc-cards-grid fc-related-grid">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
