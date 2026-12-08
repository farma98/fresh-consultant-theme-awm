<?php
/**
 * Template Name: Pendaftaran Pelatihan (Multi-Step)
 * Template Post Type: page
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Auto-prefill jika datang dari halaman detail pelatihan (?pelatihan_id=... atau ?judul=...).
$prefill_id     = isset( $_GET['pelatihan_id'] ) ? absint( $_GET['pelatihan_id'] ) : 0;
$prefill_judul  = isset( $_GET['judul'] ) ? sanitize_text_field( wp_unslash( $_GET['judul'] ) ) : '';
$prefill_metode = '';
$prefill_lokasi = '';

if ( $prefill_id > 0 && 'pelatihan' === get_post_type( $prefill_id ) ) {
	$prefill_judul  = get_the_title( $prefill_id );
	$pelatihan_meta = fc_get_pelatihan_meta( $prefill_id );
	$prefill_metode = $pelatihan_meta['metode'];
	$prefill_lokasi = $pelatihan_meta['lokasi'];
}

$all_pelatihan_titles = get_posts(
	array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'fields'         => 'ids',
	)
);

$metode_terms = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$panel_img    = FC_THEME_URI . '/assets/images/pendaftaran-engineer.svg';
?>

<section class="fc-pendaftaran-page">
	<div class="fc-container">
		<div class="fc-split-card">
			<!-- Panel Kiri Dark Navy -->
			<div class="fc-split-left">
				<div class="fc-split-left-copy">
					<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
					<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				</div>

				<div class="fc-split-left-art">
					<img src="<?php echo esc_url( $panel_img ); ?>" alt="<?php esc_attr_e( 'Ilustrasi peserta pelatihan Fresh Consultant', 'fresh-consultant' ); ?>" />
				</div>
			</div>

			<!-- Panel Kanan Multi-Step Form -->
			<div class="fc-split-right">
				<div id="fc-multistep-wrapper">
					<h2 class="fc-ms-heading"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

					<!-- 3-Segment Progress Bar -->
					<div class="fc-progress-block" aria-live="polite">
						<div class="fc-progress-segments" id="fc-progress-segments">
							<span class="fc-progress-seg is-active" data-step-seg="1"></span>
							<span class="fc-progress-seg" data-step-seg="2"></span>
							<span class="fc-progress-seg" data-step-seg="3"></span>
						</div>
						<div class="fc-progress-meta">
							<span id="fc-step-counter"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
							<span id="fc-step-subtitle"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
						</div>
					</div>

					<form id="fc-multistep-form" class="fc-multistep-form" novalidate>
						<input type="hidden" name="source" value="Multi-Step Form" />
						<input type="hidden" name="pelatihan_id" value="<?php echo esc_attr( (string) $prefill_id ); ?>" />

						<div class="fc-form-alert" id="fc-ms-form-alert" hidden></div>

						<!-- STEP 1: Informasi Pelatihan -->
						<div class="fc-step-pane is-active" data-step="1">
							<h3 class="fc-step-section-title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

							<div class="fc-ms-grid-2">
								<div class="fc-form-group">
									<label for="fc_ms_judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
									<input
										type="text"
										id="fc_ms_judul"
										name="judul_pelatihan"
										list="fc-pelatihan-datalist"
										value="<?php echo esc_attr( $prefill_judul ); ?>"
										placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>"
										required
									/>
									<datalist id="fc-pelatihan-datalist">
										<?php foreach ( $all_pelatihan_titles as $pid ) : ?>
											<option value="<?php echo esc_attr( get_the_title( $pid ) ); ?>"></option>
										<?php endforeach; ?>
									</datalist>
									<span class="fc-field-error" data-error-for="judul_pelatihan"></span>
								</div>

								<div class="fc-form-group">
									<label for="fc_ms_peserta"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_ms_peserta"
										name="jumlah_peserta"
										placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>"
									/>
									<span class="fc-field-error" data-error-for="jumlah_peserta"></span>
								</div>
							</div>

							<div class="fc-form-group">
								<label for="fc_ms_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
								<input
									type="text"
									id="fc_ms_perusahaan"
									name="perusahaan"
									placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>"
									required
								/>
								<span class="fc-field-error" data-error-for="perusahaan"></span>
							</div>

							<div class="fc-step-actions is-end">
								<button type="button" class="fc-btn fc-btn-primary fc-next-step" data-next="2">
									<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 18l6-6-6-6"/></svg>
								</button>
							</div>
						</div>

						<!-- STEP 2: Data Penanggung Jawab -->
						<div class="fc-step-pane" data-step="2" hidden>
							<h3 class="fc-step-section-title"><?php esc_html_e( 'Data Penanggung Jawab (PIC)', 'fresh-consultant' ); ?></h3>

							<div class="fc-ms-grid-2">
								<div class="fc-form-group">
									<label for="fc_ms_nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
									<input
										type="text"
										id="fc_ms_nama"
										name="nama"
										placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>"
										required
									/>
									<span class="fc-field-error" data-error-for="nama"></span>
								</div>

								<div class="fc-form-group">
									<label for="fc_ms_jabatan"><?php esc_html_e( 'Jabatan / Divisi', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_ms_jabatan"
										name="jabatan"
										placeholder="<?php esc_attr_e( 'Contoh : HRD / HSE Supervisor', 'fresh-consultant' ); ?>"
									/>
									<span class="fc-field-error" data-error-for="jabatan"></span>
								</div>
							</div>

							<div class="fc-ms-grid-2">
								<div class="fc-form-group">
									<label for="fc_ms_email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
									<input
										type="email"
										id="fc_ms_email"
										name="email"
										placeholder="<?php esc_attr_e( 'Masukkan email aktif Anda', 'fresh-consultant' ); ?>"
										required
									/>
									<span class="fc-field-error" data-error-for="email"></span>
								</div>

								<div class="fc-form-group">
									<label for="fc_ms_hp"><?php esc_html_e( 'No. HP / WhatsApp', 'fresh-consultant' ); ?> <span class="fc-req">*</span></label>
									<input
										type="tel"
										id="fc_ms_hp"
										name="hp"
										placeholder="<?php esc_attr_e( 'Contoh : 081234567890', 'fresh-consultant' ); ?>"
										required
									/>
									<span class="fc-field-error" data-error-for="hp"></span>
								</div>
							</div>

							<div class="fc-step-actions">
								<button type="button" class="fc-btn fc-btn-outline fc-prev-step" data-prev="1">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
									<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
								</button>
								<button type="button" class="fc-btn fc-btn-primary fc-next-step" data-next="3">
									<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 18l6-6-6-6"/></svg>
								</button>
							</div>
						</div>

						<!-- STEP 3: Jadwal & Konfirmasi -->
						<div class="fc-step-pane" data-step="3" hidden>
							<h3 class="fc-step-section-title"><?php esc_html_e( 'Preferensi Pelaksanaan & Konfirmasi', 'fresh-consultant' ); ?></h3>

							<div class="fc-ms-grid-2">
								<div class="fc-form-group">
									<label for="fc_ms_metode"><?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?></label>
									<select id="fc_ms_metode" name="metode">
										<option value=""><?php esc_html_e( 'Pilih metode pelatihan', 'fresh-consultant' ); ?></option>
										<?php if ( ! is_wp_error( $metode_terms ) ) : ?>
											<?php foreach ( $metode_terms as $term ) : ?>
												<option value="<?php echo esc_attr( $term->name ); ?>" <?php selected( $prefill_metode, $term->name ); ?>>
													<?php echo esc_html( $term->name ); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</div>

								<div class="fc-form-group">
									<label for="fc_ms_lokasi"><?php esc_html_e( 'Lokasi / Kota', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_ms_lokasi"
										name="lokasi"
										value="<?php echo esc_attr( $prefill_lokasi ); ?>"
										placeholder="<?php esc_attr_e( 'Contoh : Yogyakarta / In-House', 'fresh-consultant' ); ?>"
									/>
								</div>
							</div>

							<div class="fc-form-group">
								<label for="fc_ms_tanggal"><?php esc_html_e( 'Rencana Tanggal Pelatihan', 'fresh-consultant' ); ?></label>
								<input type="date" id="fc_ms_tanggal" name="rencana_tanggal" />
							</div>

							<div class="fc-form-group">
								<label for="fc_ms_pesan"><?php esc_html_e( 'Catatan / Kebutuhan Khusus', 'fresh-consultant' ); ?></label>
								<textarea id="fc_ms_pesan" name="pesan" rows="3" placeholder="<?php esc_attr_e( 'Tuliskan kebutuhan tambahan atau pertanyaan Anda (opsional)...', 'fresh-consultant' ); ?>"></textarea>
							</div>

							<!-- Ringkasan Data sebelum Kirim -->
							<div class="fc-ms-summary" id="fc-ms-summary">
								<h4><?php esc_html_e( 'Ringkasan Pendaftaran', 'fresh-consultant' ); ?></h4>
								<dl class="fc-summary-dl">
									<div><dt><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></dt><dd data-summary="judul_pelatihan">-</dd></div>
									<div><dt><?php esc_html_e( 'Perusahaan', 'fresh-consultant' ); ?></dt><dd data-summary="perusahaan">-</dd></div>
									<div><dt><?php esc_html_e( 'PIC / Kontak', 'fresh-consultant' ); ?></dt><dd data-summary="pic">-</dd></div>
								</dl>
							</div>

							<div class="fc-step-actions">
								<button type="button" class="fc-btn fc-btn-outline fc-prev-step" data-prev="2">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
									<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
								</button>
								<button type="submit" class="fc-btn fc-btn-primary" id="fc-ms-submit-btn">
									<span class="fc-btn-label"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- Layar Sukses Setelah Submit -->
				<div class="fc-ms-success" id="fc-ms-success" hidden>
					<div class="fc-success-icon" aria-hidden="true">
						<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
					</div>
					<h3><?php esc_html_e( 'Pendaftaran Berhasil Dikirim!', 'fresh-consultant' ); ?></h3>
					<p id="fc-ms-success-text"><?php esc_html_e( 'Terima kasih telah mendaftar. Konsultan pelatihan kami akan segera menghubungi Anda melalui email atau WhatsApp.', 'fresh-consultant' ); ?></p>
					<div class="fc-success-actions">
						<button type="button" class="fc-btn fc-btn-outline" id="fc-ms-reset-btn">
							<?php esc_html_e( 'Daftarkan Pelatihan Lain', 'fresh-consultant' ); ?>
						</button>
						<a class="fc-btn fc-btn-primary" href="<?php echo esc_url( fc_get_catalog_url() ); ?>">
							<?php esc_html_e( 'Lihat Katalog Pelatihan', 'fresh-consultant' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
