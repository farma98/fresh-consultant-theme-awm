<?php
/**
 * Native Meta Boxes untuk CPT `pelatihan`
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan meta box detail pelatihan di layar edit post.
 */
function fc_add_pelatihan_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail & Kurikulum Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_boxes' );

/**
 * Mengubah array list menjadi string per baris untuk textarea admin.
 *
 * @param mixed $items Daftar string.
 * @return string
 */
function fc_array_to_lines( $items ) {
	if ( ! is_array( $items ) ) {
		return '';
	}
	return implode( "\n", array_map( 'strval', $items ) );
}

/**
 * Memecah input textarea per baris menjadi array bersih.
 *
 * @param string $raw_text Teks dari textarea.
 * @return array<int, string>
 */
function fc_lines_to_array( $raw_text ) {
	$lines  = preg_split( '/\r\n|\r|\n/', (string) $raw_text );
	$result = array();
	if ( is_array( $lines ) ) {
		foreach ( $lines as $line ) {
			$clean = sanitize_text_field( trim( $line ) );
			if ( '' !== $clean ) {
				$result[] = $clean;
			}
		}
	}
	return $result;
}

/**
 * Render HTML meta box Detail Pelatihan.
 *
 * @param WP_Post $post Objek post saat ini.
 */
function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$meta = fc_get_pelatihan_meta( $post->ID );

	$jadwal_lines = array();
	foreach ( $meta['jadwal_list'] as $row ) {
		$tgl    = isset( $row['tanggal'] ) ? $row['tanggal'] : '';
		$tempat = isset( $row['tempat'] ) ? $row['tempat'] : '-';
		$kota   = isset( $row['kota'] ) ? $row['kota'] : '';
		if ( '' !== $tgl || '' !== $kota ) {
			$jadwal_lines[] = $tgl . ' | ' . $tempat . ' | ' . $kota;
		}
	}

	$modul_blocks = array();
	foreach ( $meta['modul_groups'] as $group ) {
		$title = isset( $group['title'] ) ? $group['title'] : '';
		$items = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
		if ( '' !== $title ) {
			$block = '## ' . $title;
			if ( ! empty( $items ) ) {
				$block .= "\n" . implode( "\n", $items );
			}
			$modul_blocks[] = $block;
		}
	}
	?>
	<style>
		.fc-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin-bottom: 16px; }
		.fc-meta-field { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
		.fc-meta-field label { font-weight: 600; color: #1e293b; }
		.fc-meta-field input[type="text"],
		.fc-meta-field input[type="date"],
		.fc-meta-field textarea { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; }
		.fc-meta-help { font-size: 12px; color: #64748b; margin: 0; }
		@media (max-width: 782px) { .fc-meta-grid { grid-template-columns: 1fr; } }
	</style>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_tanggal_display"><?php esc_html_e( 'Teks Tanggal Pelatihan (Tampil di Card & Info Bar)', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_tanggal_display" name="fc_tanggal_display" value="<?php echo esc_attr( $meta['tanggal_display'] ); ?>" placeholder="Contoh: 2 - 4 September 2026" />
		</div>
		<div class="fc-meta-field">
			<label for="fc_tanggal_start"><?php esc_html_e( 'Tanggal Mulai (Untuk Pengurutan Jadwal Terdekat)', 'fresh-consultant' ); ?></label>
			<input type="date" id="fc_tanggal_start" name="fc_tanggal_start" value="<?php echo esc_attr( $meta['tanggal_start'] ); ?>" />
		</div>
	</div>

	<div class="fc-meta-field">
		<label for="fc_cert_badge"><?php esc_html_e( 'Badge Sertifikat (Tampil di Header Detail)', 'fresh-consultant' ); ?></label>
		<input type="text" id="fc_cert_badge" name="fc_cert_badge" value="<?php echo esc_attr( $meta['cert_badge'] ); ?>" placeholder="Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)" />
	</div>

	<div class="fc-meta-field">
		<label for="fc_modul_groups_raw"><?php esc_html_e( 'Modul yang Dipelajari (Kelompok Kurikulum)', 'fresh-consultant' ); ?></label>
		<textarea id="fc_modul_groups_raw" name="fc_modul_groups_raw" rows="8" placeholder="## Kelompok Dasar&#10;Peraturan Perundang-Undangan K3 (2JP)&#10;&#10;## Kelompok Inti&#10;Teori dan Praktek Kerja Aman (4JP)"><?php echo esc_textarea( implode( "\n\n", $modul_blocks ) ); ?></textarea>
		<p class="fc-meta-help"><?php esc_html_e( 'Awali nama kelompok dengan "## " lalu tulis daftar materi di baris bawahnya (satu materi per baris).', 'fresh-consultant' ); ?></p>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_persyaratan_raw"><?php esc_html_e( 'Persyaratan Peserta (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_persyaratan_raw" name="fc_persyaratan_raw" rows="5"><?php echo esc_textarea( fc_array_to_lines( $meta['persyaratan'] ) ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_fasilitas_raw"><?php esc_html_e( 'Fasilitas Pelatihan (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_fasilitas_raw" name="fc_fasilitas_raw" rows="5"><?php echo esc_textarea( fc_array_to_lines( $meta['fasilitas'] ) ); ?></textarea>
		</div>
	</div>

	<div class="fc-meta-grid">
		<div class="fc-meta-field">
			<label for="fc_training_methods_raw"><?php esc_html_e( 'Training Method (1 poin per baris)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_training_methods_raw" name="fc_training_methods_raw" rows="5"><?php echo esc_textarea( fc_array_to_lines( $meta['training_methods'] ) ); ?></textarea>
		</div>
		<div class="fc-meta-field">
			<label for="fc_jadwal_raw"><?php esc_html_e( 'Jadwal Pelatihan Tersedia (Format: Tanggal | Tempat | Kota)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_jadwal_raw" name="fc_jadwal_raw" rows="5" placeholder="12 - 16 Agustus 2026 | - | Yogyakarta"><?php echo esc_textarea( implode( "\n", $jadwal_lines ) ); ?></textarea>
			<p class="fc-meta-help"><?php esc_html_e( 'Pisahkan Tanggal, Tempat, dan Kota dengan tanda "|". Satu jadwal per baris.', 'fresh-consultant' ); ?></p>
		</div>
	</div>
	<?php
}

/**
 * Mem-parse format teks "## Nama Kelompok" menjadi array terstruktur modul.
 *
 * @param string $raw_text Teks input modul.
 * @return array<int, array<string, mixed>>
 */
function fc_parse_modul_groups_raw( $raw_text ) {
	$lines         = preg_split( '/\r\n|\r|\n/', (string) $raw_text );
	$groups        = array();
	$current_index = -1;

	if ( ! is_array( $lines ) ) {
		return $groups;
	}

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' === $trimmed ) {
			continue;
		}

		if ( 0 === strpos( $trimmed, '##' ) ) {
			$title           = sanitize_text_field( trim( substr( $trimmed, 2 ) ) );
			$groups[]        = array(
				'title' => $title,
				'items' => array(),
			);
			$current_index   = count( $groups ) - 1;
		} else {
			if ( $current_index < 0 ) {
				$groups[]      = array(
					'title' => __( 'Kelompok Dasar', 'fresh-consultant' ),
					'items' => array(),
				);
				$current_index = 0;
			}
			$groups[ $current_index ]['items'][] = sanitize_text_field( $trimmed );
		}
	}

	return $groups;
}

/**
 * Mem-parse jadwal format "Tanggal | Tempat | Kota" menjadi array.
 *
 * @param string $raw_text Teks jadwal.
 * @return array<int, array<string, string>>
 */
function fc_parse_jadwal_raw( $raw_text ) {
	$lines  = preg_split( '/\r\n|\r|\n/', (string) $raw_text );
	$result = array();

	if ( ! is_array( $lines ) ) {
		return $result;
	}

	foreach ( $lines as $line ) {
		$trimmed = trim( $line );
		if ( '' === $trimmed ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $trimmed ) );
		$result[] = array(
			'tanggal' => sanitize_text_field( isset( $parts[0] ) ? $parts[0] : '' ),
			'tempat'  => sanitize_text_field( isset( $parts[1] ) && '' !== $parts[1] ? $parts[1] : '-' ),
			'kota'    => sanitize_text_field( isset( $parts[2] ) ? $parts[2] : '' ),
		);
	}

	return $result;
}

/**
 * Menyimpan data meta box saat post pelatihan disimpan.
 *
 * @param int $post_id ID post pelatihan.
 */
function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$tanggal_display = isset( $_POST['fc_tanggal_display'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_tanggal_display'] ) ) : '';
	$tanggal_start   = isset( $_POST['fc_tanggal_start'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_tanggal_start'] ) ) : '';
	$cert_badge      = isset( $_POST['fc_cert_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_cert_badge'] ) ) : '';

	$modul_raw       = isset( $_POST['fc_modul_groups_raw'] ) ? wp_unslash( $_POST['fc_modul_groups_raw'] ) : '';
	$persyaratan_raw = isset( $_POST['fc_persyaratan_raw'] ) ? wp_unslash( $_POST['fc_persyaratan_raw'] ) : '';
	$fasilitas_raw   = isset( $_POST['fc_fasilitas_raw'] ) ? wp_unslash( $_POST['fc_fasilitas_raw'] ) : '';
	$methods_raw     = isset( $_POST['fc_training_methods_raw'] ) ? wp_unslash( $_POST['fc_training_methods_raw'] ) : '';
	$jadwal_raw      = isset( $_POST['fc_jadwal_raw'] ) ? wp_unslash( $_POST['fc_jadwal_raw'] ) : '';

	update_post_meta( $post_id, '_fc_tanggal_display', $tanggal_display );
	update_post_meta( $post_id, '_fc_tanggal_start', $tanggal_start );
	update_post_meta( $post_id, '_fc_cert_badge', $cert_badge );
	update_post_meta( $post_id, '_fc_modul_groups', fc_parse_modul_groups_raw( $modul_raw ) );
	update_post_meta( $post_id, '_fc_persyaratan', fc_lines_to_array( $persyaratan_raw ) );
	update_post_meta( $post_id, '_fc_fasilitas', fc_lines_to_array( $fasilitas_raw ) );
	update_post_meta( $post_id, '_fc_training_methods', fc_lines_to_array( $methods_raw ) );
	update_post_meta( $post_id, '_fc_jadwal_list', fc_parse_jadwal_raw( $jadwal_raw ) );
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );
