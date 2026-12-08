<?php
/**
 * Query Helpers & AJAX Handlers untuk Katalog Pelatihan + Form Pendaftaran
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Membangun argumen WP_Query untuk section Sertifikasi / Non Sertifikasi.
 *
 * @param string               $sertifikasi_slug Slug term `jenis_sertifikasi` ('sertifikasi' atau 'non-sertifikasi').
 * @param array<string, mixed> $filters          Filter aktif (search, kategori, metode, lokasi, sort, paged).
 * @param int                  $per_page         Jumlah item per halaman.
 * @return array<string, mixed>
 */
function fc_build_pelatihan_query_args( $sertifikasi_slug, $filters = array(), $per_page = 6 ) {
	$paged = isset( $filters['paged'] ) ? max( 1, (int) $filters['paged'] ) : 1;

	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'slug',
			'terms'    => $sertifikasi_slug,
		),
	);

	if ( ! empty( $filters['kategori'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_title( (string) $filters['kategori'] ),
		);
	}

	if ( ! empty( $filters['metode'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_title( (string) $filters['metode'] ),
		);
	}

	if ( ! empty( $filters['lokasi'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_title( (string) $filters['lokasi'] ),
		);
	}

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'tax_query'      => $tax_query,
	);

	if ( ! empty( $filters['search'] ) ) {
		$args['s'] = sanitize_text_field( (string) $filters['search'] );
	}

	$sort = isset( $filters['sort'] ) ? sanitize_key( (string) $filters['sort'] ) : 'terbaru';
	switch ( $sort ) {
		case 'az':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'za':
			$args['orderby'] = 'title';
			$args['order']   = 'DESC';
			break;
		case 'jadwal':
			$args['meta_key'] = '_fc_tanggal_start';
			$args['orderby']  = 'meta_value';
			$args['order']    = 'ASC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
	}

	return $args;
}

/**
 * Render grid kartu pelatihan untuk suatu WP_Query.
 *
 * @param WP_Query $query Objek query pelatihan.
 * @return string
 */
function fc_render_pelatihan_grid_html( $query ) {
	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/card-pelatihan' );
		}
		wp_reset_postdata();
	} else {
		?>
		<div class="fc-empty-state">
			<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
				<circle cx="11" cy="11" r="8"></circle>
				<path d="M21 21l-4.35-4.35"></path>
			</svg>
			<h3><?php esc_html_e( 'Pelatihan tidak ditemukan', 'fresh-consultant' ); ?></h3>
			<p><?php esc_html_e( 'Coba ubah kata kunci pencarian atau pilih kombinasi filter lainnya.', 'fresh-consultant' ); ?></p>
		</div>
		<?php
	}
	return (string) ob_get_clean();
}

/**
 * Render pagination independen per section (Sertifikasi / Non Sertifikasi).
 *
 * @param int    $current_page Halaman aktif saat ini.
 * @param int    $total_pages  Total halaman.
 * @param string $section_key  'sertifikasi' atau 'non-sertifikasi'.
 * @param string $query_param  Nama query param URL ('paged_sert' atau 'paged_non').
 * @return string
 */
function fc_render_section_pagination_html( $current_page, $total_pages, $section_key, $query_param ) {
	if ( $total_pages <= 1 ) {
		return '';
	}

	ob_start();
	$prev_page = max( 1, $current_page - 1 );
	$next_page = min( $total_pages, $current_page + 1 );
	?>
	<nav class="fc-pagination" aria-label="<?php echo esc_attr( sprintf( __( 'Navigasi halaman %s', 'fresh-consultant' ), $section_key ) ); ?>" data-section="<?php echo esc_attr( $section_key ); ?>">
		<a href="<?php echo esc_url( add_query_arg( $query_param, $prev_page ) ); ?>"
		   class="fc-page-btn fc-page-arrow <?php echo ( $current_page <= 1 ) ? 'is-disabled' : ''; ?>"
		   data-page="<?php echo esc_attr( (string) $prev_page ); ?>"
		   aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh-consultant' ); ?>"
		   <?php echo ( $current_page <= 1 ) ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 18l-6-6 6-6"/></svg>
		</a>

		<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
			<a href="<?php echo esc_url( add_query_arg( $query_param, $i ) ); ?>"
			   class="fc-page-btn <?php echo ( $i === $current_page ) ? 'is-active' : ''; ?>"
			   data-page="<?php echo esc_attr( (string) $i ); ?>"
			   <?php echo ( $i === $current_page ) ? 'aria-current="page"' : ''; ?>>
				<?php echo esc_html( (string) $i ); ?>
			</a>
		<?php endfor; ?>

		<a href="<?php echo esc_url( add_query_arg( $query_param, $next_page ) ); ?>"
		   class="fc-page-btn fc-page-arrow <?php echo ( $current_page >= $total_pages ) ? 'is-disabled' : ''; ?>"
		   data-page="<?php echo esc_attr( (string) $next_page ); ?>"
		   aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh-consultant' ); ?>"
		   <?php echo ( $current_page >= $total_pages ) ? 'aria-disabled="true" tabindex="-1"' : ''; ?>>
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 18l6-6-6-6"/></svg>
		</a>
	</nav>
	<?php
	return (string) ob_get_clean();
}

/**
 * AJAX Handler: Filter & Dual Pagination independen untuk Katalog Pelatihan.
 */
function fc_ajax_filter_pelatihan() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$section     = isset( $_POST['section'] ) ? sanitize_key( wp_unslash( $_POST['section'] ) ) : 'all';
	$search      = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
	$kategori    = isset( $_POST['kategori'] ) ? sanitize_title( wp_unslash( $_POST['kategori'] ) ) : '';
	$metode      = isset( $_POST['metode'] ) ? sanitize_title( wp_unslash( $_POST['metode'] ) ) : '';
	$sertifikasi = isset( $_POST['sertifikasi'] ) ? sanitize_title( wp_unslash( $_POST['sertifikasi'] ) ) : '';
	$lokasi      = isset( $_POST['lokasi'] ) ? sanitize_title( wp_unslash( $_POST['lokasi'] ) ) : '';
	$sort        = isset( $_POST['sort'] ) ? sanitize_key( wp_unslash( $_POST['sort'] ) ) : 'terbaru';
	$paged_sert  = isset( $_POST['paged_sert'] ) ? max( 1, absint( $_POST['paged_sert'] ) ) : 1;
	$paged_non   = isset( $_POST['paged_non'] ) ? max( 1, absint( $_POST['paged_non'] ) ) : 1;

	$base_filters = array(
		'search'   => $search,
		'kategori' => $kategori,
		'metode'   => $metode,
		'lokasi'   => $lokasi,
		'sort'     => $sort,
	);

	$response = array(
		'sertifikasi_filter' => $sertifikasi,
	);

	if ( 'all' === $section || 'sertifikasi' === $section ) {
		$args_sert  = fc_build_pelatihan_query_args( 'sertifikasi', array_merge( $base_filters, array( 'paged' => $paged_sert ) ), 6 );
		$query_sert = new WP_Query( $args_sert );

		$response['sertifikasi'] = array(
			'grid_html'       => fc_render_pelatihan_grid_html( $query_sert ),
			'pagination_html' => fc_render_section_pagination_html( $paged_sert, (int) $query_sert->max_num_pages, 'sertifikasi', 'paged_sert' ),
			'found'           => (int) $query_sert->found_posts,
		);
	}

	if ( 'all' === $section || 'non-sertifikasi' === $section ) {
		$args_non  = fc_build_pelatihan_query_args( 'non-sertifikasi', array_merge( $base_filters, array( 'paged' => $paged_non ) ), 6 );
		$query_non = new WP_Query( $args_non );

		$response['non_sertifikasi'] = array(
			'grid_html'       => fc_render_pelatihan_grid_html( $query_non ),
			'pagination_html' => fc_render_section_pagination_html( $paged_non, (int) $query_non->max_num_pages, 'non-sertifikasi', 'paged_non' ),
			'found'           => (int) $query_non->found_posts,
		);
	}

	wp_send_json_success( $response );
}
add_action( 'wp_ajax_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );
add_action( 'wp_ajax_nopriv_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );


/**
 * AJAX Handler: Menyimpan pendaftaran dari Quick Form (Design 1.2) maupun Multi-Step Form (Design 1.3)
 * ke CPT privat `pendaftaran`.
 */
function fc_ajax_submit_pendaftaran() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$source          = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'Quick Form';
	$nama            = isset( $_POST['nama'] ) ? sanitize_text_field( wp_unslash( $_POST['nama'] ) ) : '';
	$perusahaan      = isset( $_POST['perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['perusahaan'] ) ) : '';
	$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$hp              = isset( $_POST['hp'] ) ? sanitize_text_field( wp_unslash( $_POST['hp'] ) ) : '';
	$judul_pelatihan = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$pelatihan_id    = isset( $_POST['pelatihan_id'] ) ? absint( $_POST['pelatihan_id'] ) : 0;
	$jumlah_peserta  = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '';
	$jabatan         = isset( $_POST['jabatan'] ) ? sanitize_text_field( wp_unslash( $_POST['jabatan'] ) ) : '';
	$metode          = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$lokasi          = isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '';
	$rencana_tanggal = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '';
	$pesan           = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

	$errors = array();

	if ( '' === $nama ) {
		$errors['nama'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $perusahaan ) {
		$errors['perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}
	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Masukkan alamat email yang valid.', 'fresh-consultant' );
	}
	$hp_digits = preg_replace( '/\D+/', '', $hp );
	if ( '' === $hp || strlen( (string) $hp_digits ) < 9 ) {
		$errors['hp'] = __( 'Nomor HP / WhatsApp minimal 9 digit angka.', 'fresh-consultant' );
	}
	if ( '' === $judul_pelatihan ) {
		$errors['judul_pelatihan'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
	}
	if ( 'Quick Form' === $source && '' === $pesan ) {
		$errors['pesan'] = __( 'Pesan wajib diisi.', 'fresh-consultant' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Mohon periksa kembali data yang Anda masukkan.', 'fresh-consultant' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$post_title = sprintf( '%s — %s', $nama, $perusahaan );

	$reg_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_title'  => $post_title,
			'post_status' => 'publish',
		),
		true
	);

	if ( is_wp_error( $reg_id ) || ! $reg_id ) {
		wp_send_json_error(
			array(
				'message' => __( 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba kembali.', 'fresh-consultant' ),
			),
			500
		);
	}

	update_post_meta( $reg_id, '_fc_reg_source', $source );
	update_post_meta( $reg_id, '_fc_reg_status', 'baru' );
	update_post_meta( $reg_id, '_fc_reg_nama', $nama );
	update_post_meta( $reg_id, '_fc_reg_perusahaan', $perusahaan );
	update_post_meta( $reg_id, '_fc_reg_email', $email );
	update_post_meta( $reg_id, '_fc_reg_hp', $hp );
	update_post_meta( $reg_id, '_fc_reg_judul_pelatihan', $judul_pelatihan );
	update_post_meta( $reg_id, '_fc_reg_pelatihan_id', $pelatihan_id );
	update_post_meta( $reg_id, '_fc_reg_jumlah_peserta', $jumlah_peserta );
	update_post_meta( $reg_id, '_fc_reg_jabatan', $jabatan );
	update_post_meta( $reg_id, '_fc_reg_metode', $metode );
	update_post_meta( $reg_id, '_fc_reg_lokasi', $lokasi );
	update_post_meta( $reg_id, '_fc_reg_rencana_tanggal', $rencana_tanggal );
	update_post_meta( $reg_id, '_fc_reg_pesan', $pesan );

	wp_send_json_success(
		array(
			'registration_id' => $reg_id,
			'message'         => __( 'Pendaftaran berhasil dikirim! Tim Fresh Consultant akan segera menghubungi Anda.', 'fresh-consultant' ),
		)
	);
}
add_action( 'wp_ajax_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );
add_action( 'wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_ajax_submit_pendaftaran' );
