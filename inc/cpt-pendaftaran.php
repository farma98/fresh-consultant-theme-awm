<?php
/**
 * Private Custom Post Type: Pendaftaran Pelatihan (Leads/Submissions)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan CPT privat `pendaftaran` untuk menyimpan data registrasi form.
 */
function fc_register_pendaftaran_cpt() {
	register_post_type(
		'pendaftaran',
		array(
			'labels'              => array(
				'name'               => _x( 'Data Pendaftaran', 'Post type general name', 'fresh-consultant' ),
				'singular_name'      => _x( 'Pendaftaran', 'Post type singular name', 'fresh-consultant' ),
				'menu_name'          => _x( 'Pendaftaran', 'Admin Menu text', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pendaftaran', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'edit_item'          => __( 'Detail Pendaftaran', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pendaftaran', 'fresh-consultant' ),
				'not_found'          => __( 'Belum ada data pendaftaran.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pendaftaran di tempat sampah.', 'fresh-consultant' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_admin_bar'   => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 6,
			'menu_icon'           => 'dashicons-clipboard',
			'supports'            => array( 'title' ),
			'capabilities'        => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'fc_register_pendaftaran_cpt' );

/**
 * Daftar status tindak lanjut pendaftaran.
 *
 * @return array<string, string>
 */
function fc_get_pendaftaran_statuses() {
	return array(
		'baru'      => __( 'Baru Masuk', 'fresh-consultant' ),
		'dihubungi' => __( 'Sudah Dihubungi', 'fresh-consultant' ),
		'terdaftar' => __( 'Terkonfirmasi / Terdaftar', 'fresh-consultant' ),
		'selesai'   => __( 'Selesai', 'fresh-consultant' ),
	);
}

/**
 * Menambahkan meta box detail pendaftaran di WP Admin.
 */
function fc_add_pendaftaran_meta_boxes() {
	add_meta_box(
		'fc_pendaftaran_detail',
		__( 'Informasi Pendaftaran Peserta', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pendaftaran_meta_boxes' );

/**
 * Render HTML detail data pendaftaran pada layar edit CPT `pendaftaran`.
 *
 * @param WP_Post $post Objek post pendaftaran.
 */
function fc_render_pendaftaran_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pendaftaran_status', 'fc_pendaftaran_status_nonce' );

	$fields = array(
		'Sumber Form'        => get_post_meta( $post->ID, '_fc_reg_source', true ),
		'Judul Pelatihan'    => get_post_meta( $post->ID, '_fc_reg_judul_pelatihan', true ),
		'Jumlah Peserta'     => get_post_meta( $post->ID, '_fc_reg_jumlah_peserta', true ),
		'Nama Perusahaan'    => get_post_meta( $post->ID, '_fc_reg_perusahaan', true ),
		'Nama Lengkap'       => get_post_meta( $post->ID, '_fc_reg_nama', true ),
		'Jabatan / Divisi'   => get_post_meta( $post->ID, '_fc_reg_jabatan', true ),
		'Email'              => get_post_meta( $post->ID, '_fc_reg_email', true ),
		'No. HP / WhatsApp'  => get_post_meta( $post->ID, '_fc_reg_hp', true ),
		'Preferensi Metode'  => get_post_meta( $post->ID, '_fc_reg_metode', true ),
		'Preferensi Lokasi'  => get_post_meta( $post->ID, '_fc_reg_lokasi', true ),
		'Rencana Tanggal'    => get_post_meta( $post->ID, '_fc_reg_rencana_tanggal', true ),
		'Pesan / Catatan'    => get_post_meta( $post->ID, '_fc_reg_pesan', true ),
	);

	$current_status = (string) get_post_meta( $post->ID, '_fc_reg_status', true );
	if ( '' === $current_status ) {
		$current_status = 'baru';
	}
	$statuses = fc_get_pendaftaran_statuses();
	?>
	<table class="form-table" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><label for="fc_reg_status"><?php esc_html_e( 'Status Tindak Lanjut', 'fresh-consultant' ); ?></label></th>
				<td>
					<select name="fc_reg_status" id="fc_reg_status">
						<?php foreach ( $statuses as $key => $label ) : ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $current_status, $key ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<?php foreach ( $fields as $label => $value ) : ?>
				<?php if ( '' !== (string) $value ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $label ); ?></th>
						<td><?php echo nl2br( esc_html( (string) $value ) ); ?></td>
					</tr>
				<?php endif; ?>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Menyimpan perubahan status pendaftaran dari admin.
 *
 * @param int $post_id ID post pendaftaran.
 */
function fc_save_pendaftaran_status( $post_id ) {
	if ( ! isset( $_POST['fc_pendaftaran_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pendaftaran_status_nonce'] ) ), 'fc_save_pendaftaran_status' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['fc_reg_status'] ) ) {
		$status   = sanitize_key( wp_unslash( $_POST['fc_reg_status'] ) );
		$statuses = fc_get_pendaftaran_statuses();
		if ( isset( $statuses[ $status ] ) ) {
			update_post_meta( $post_id, '_fc_reg_status', $status );
		}
	}
}
add_action( 'save_post_pendaftaran', 'fc_save_pendaftaran_status' );

/**
 * Kustomisasi kolom tabel di daftar admin CPT `pendaftaran`.
 *
 * @param array<string, string> $columns Kolom bawaan.
 * @return array<string, string>
 */
function fc_pendaftaran_admin_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'title'      => __( 'Pemohon & Perusahaan', 'fresh-consultant' ),
		'pelatihan'  => __( 'Program Pelatihan', 'fresh-consultant' ),
		'kontak'     => __( 'Kontak', 'fresh-consultant' ),
		'sumber'     => __( 'Sumber', 'fresh-consultant' ),
		'status_reg' => __( 'Status', 'fresh-consultant' ),
		'date'       => __( 'Tanggal Masuk', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_admin_columns' );

/**
 * Mengisi nilai kolom kustom di daftar admin CPT `pendaftaran`.
 *
 * @param string $column  Nama kolom.
 * @param int    $post_id ID post.
 */
function fc_pendaftaran_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'pelatihan':
			$judul   = (string) get_post_meta( $post_id, '_fc_reg_judul_pelatihan', true );
			$peserta = (string) get_post_meta( $post_id, '_fc_reg_jumlah_peserta', true );
			echo esc_html( $judul );
			if ( '' !== $peserta ) {
				echo '<br><small style="color:#64748b;">' . esc_html( $peserta ) . '</small>';
			}
			break;

		case 'kontak':
			$email = (string) get_post_meta( $post_id, '_fc_reg_email', true );
			$hp    = (string) get_post_meta( $post_id, '_fc_reg_hp', true );
			echo esc_html( $hp );
			if ( '' !== $email ) {
				echo '<br><small style="color:#64748b;">' . esc_html( $email ) . '</small>';
			}
			break;

		case 'sumber':
			$source = (string) get_post_meta( $post_id, '_fc_reg_source', true );
			echo esc_html( '' !== $source ? $source : 'Quick Form' );
			break;

		case 'status_reg':
			$status   = (string) get_post_meta( $post_id, '_fc_reg_status', true );
			$statuses = fc_get_pendaftaran_statuses();
			$label    = isset( $statuses[ $status ] ) ? $statuses[ $status ] : $statuses['baru'];
			echo '<span style="display:inline-block;padding:2px 8px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-weight:600;font-size:12px;">' . esc_html( $label ) . '</span>';
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_admin_column_content', 10, 2 );
