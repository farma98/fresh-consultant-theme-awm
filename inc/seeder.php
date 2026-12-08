<?php
/**
 * Auto-Seeder Konten Awal Program Pelatihan & Halaman Pendaftaran
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_SEED_VERSION', '1.0.1' );

/**
 * Mengembalikan daftar program pelatihan default untuk seeding awal.
 *
 * @return array<int, array<string, mixed>>
 */
function fc_get_seed_pelatihan_items() {
	$default_persyaratan = array(
		'Berpendidikan sekurang-kurangnya SLTA / sederajat (khusus program tertentu sesuai ketentuan KEMNAKER RI)',
		'Berbadan sehat jasmani dan rohani (dibuktikan dengan surat keterangan sehat)',
		'Berkelakuan baik dan berkomitmen mengikuti seluruh sesi pelatihan',
		'Surat rekomendasi atau penugasan dari instansi/perusahaan (untuk peserta korporasi)',
	);

	$default_fasilitas = array(
		'Training Kit',
		'Handout & Modul Digital',
		'Sertifikat Pelatihan Resmi',
		'1x Makan Siang & 2x Coffee Break (khusus Tatap Muka)',
		'Souvenir Eksklusif Fresh Consultant',
	);

	$default_methods = array(
		'Pre Test',
		'Presentation',
		'Discussion',
		'Case Study',
		'Post Test',
		'Evaluation',
	);

	$sertifikasi_programs = array(
		array(
			'title'           => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'kategori'        => 'Konstruksi & Ketinggian',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '2 - 4 September 2026',
			'tanggal_start'   => '2026-09-02',
			'cert_badge'      => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'content'         => '<p>Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur.</p><p>Pelatihan TKBT Tingkat 2 ini dirancang khusus untuk membekali pekerja dengan pengetahuan regulasi K3, pemilihan alat pelindung jatuh yang tepat, serta teknik kerja aman bergerak horizontal maupun vertikal sesuai standar KEMNAKER RI.</p>',
			'modul_groups'    => array(
				array(
					'title' => 'Kelompok Dasar',
					'items' => array(
						'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
					),
				),
				array(
					'title' => 'Kelompok Inti',
					'items' => array(
						'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
						'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
						'Prinsip Penerapan Faktor Jatuh (1JP)',
						'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
						'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring (1JP)',
						'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
					),
				),
				array(
					'title' => 'Kelompok Penunjang',
					'items' => array(
						'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
					),
				),
			),
			'persyaratan'     => array(
				'Berpendidikan sekurang-kurangnya berpendidikan SD',
				'Berbadan sehat',
				'Berkelakuan baik',
				'Bekerja penuh di instansi yang bersangkutan',
			),
			'fasilitas'       => array(
				'Training Kit',
				'Handout',
				'Sertifikat',
				'1x Makan Siang & 2x Coffee Break',
				'Souvenir',
			),
			'methods'         => $default_methods,
			'jadwal'          => array(
				array(
					'tanggal' => '12 - 16 Agustus 2026',
					'tempat'  => '-',
					'kota'    => 'Yogyakarta',
				),
				array(
					'tanggal' => '2 - 4 September 2026',
					'tempat'  => 'Training Center PT Fresh Galang Mandiri',
					'kota'    => 'Yogyakarta',
				),
			),
		),
		array(
			'title'           => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Online',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '12 September 2026',
			'tanggal_start'   => '2026-09-12',
			'cert_badge'      => 'Termasuk Sertifikat & SKP Ahli K3 Umum KEMNAKER RI',
		),
		array(
			'title'           => 'Pembinaan Ahli K3 Konstruksi Muda Sertifikasi BNSP',
			'kategori'        => 'Konstruksi & Ketinggian',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '15 - 19 September 2026',
			'tanggal_start'   => '2026-09-15',
			'cert_badge'      => 'Termasuk Sertifikat Kompetensi BNSP RI',
		),
		array(
			'title'           => 'Pelatihan Petugas Pertolongan Pertama Pada Kecelakaan (P3K) di Tempat Kerja',
			'kategori'        => 'Kesehatan Kerja',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '18 - 20 September 2026',
			'tanggal_start'   => '2026-09-18',
			'cert_badge'      => 'Termasuk Lisensi & Sertifikat Petugas P3K KEMNAKER RI',
		),
		array(
			'title'           => 'Pembinaan Teknisi K3 Listrik Sertifikasi KEMNAKER RI',
			'kategori'        => 'Operator & Teknis',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Surabaya',
			'tanggal_display' => '22 - 26 September 2026',
			'tanggal_start'   => '2026-09-22',
			'cert_badge'      => 'Termasuk Sertifikat & Lisensi Teknisi K3 Listrik KEMNAKER RI',
		),
		array(
			'title'           => 'Pelatihan Auditor Sistem Manajemen K3 (SMK3) PP 50 Tahun 2012',
			'kategori'        => 'Manajemen Mutu',
			'metode'          => 'Online',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '28 - 30 September 2026',
			'tanggal_start'   => '2026-09-28',
			'cert_badge'      => 'Termasuk Sertifikat Auditor Internal SMK3 Resmi',
		),
		array(
			'title'           => 'Pembinaan Operator Forklift Kelas II Sertifikasi KEMNAKER RI',
			'kategori'        => 'Operator & Teknis',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Bandung',
			'tanggal_display' => '5 - 7 Oktober 2026',
			'tanggal_start'   => '2026-10-05',
			'cert_badge'      => 'Termasuk SIO & Sertifikat Operator Forklift KEMNAKER RI',
		),
		array(
			'title'           => 'Pelatihan Petugas Peran Kebakaran (Kelas D) Sertifikasi KEMNAKER RI',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Semarang',
			'tanggal_display' => '8 - 10 Oktober 2026',
			'tanggal_start'   => '2026-10-08',
			'cert_badge'      => 'Termasuk Sertifikat Petugas Penanggulangan Kebakaran Kelas D',
		),
		array(
			'title'           => 'Pembinaan Petugas K3 Ruang Terbatas (Confined Space) Madya',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '12 - 15 Oktober 2026',
			'tanggal_start'   => '2026-10-12',
			'cert_badge'      => 'Termasuk Sertifikat & Lisensi K3 Confined Space KEMNAKER RI',
		),
		array(
			'title'           => 'Sertifikasi Lead Auditor ISO 45001:2018 Sistem Manajemen K3',
			'kategori'        => 'Manajemen Mutu',
			'metode'          => 'Online',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '19 - 23 Oktober 2026',
			'tanggal_start'   => '2026-10-19',
			'cert_badge'      => 'Termasuk Sertifikat Internasional Exemplar Global / IRCA',
		),
		array(
			'title'           => 'Pelatihan Tenaga Kerja Pada Ketinggian (TKPK) Tingkat 1 BNSP',
			'kategori'        => 'Konstruksi & Ketinggian',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '26 - 29 Oktober 2026',
			'tanggal_start'   => '2026-10-26',
			'cert_badge'      => 'Termasuk Sertifikat Kompetensi TKPK Tingkat 1',
		),
		array(
			'title'           => 'Pembinaan Ahli K3 Kimia & Pengendalian Bahan Berbahaya',
			'kategori'        => 'Lingkungan & K3L',
			'metode'          => 'Online',
			'lokasi'          => 'Bandung',
			'tanggal_display' => '2 - 6 November 2026',
			'tanggal_start'   => '2026-11-02',
			'cert_badge'      => 'Termasuk Sertifikat & SKP Ahli K3 Kimia KEMNAKER RI',
		),
		array(
			'title'           => 'Sertifikasi Penanggung Jawab Operasional Pengolahan Air Limbah (POPAL)',
			'kategori'        => 'Lingkungan & K3L',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Surabaya',
			'tanggal_display' => '9 - 11 November 2026',
			'tanggal_start'   => '2026-11-09',
			'cert_badge'      => 'Termasuk Sertifikat Kompetensi POPAL BNSP RI',
		),
		array(
			'title'           => 'Pelatihan Higiene Perusahaan, Ergonomi & Kesehatan Kerja (HIPERKES)',
			'kategori'        => 'Kesehatan Kerja',
			'metode'          => 'Online',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '16 - 20 November 2026',
			'tanggal_start'   => '2026-11-16',
			'cert_badge'      => 'Termasuk Sertifikat HIPERKES Resmi Bagi Dokter & Paramedis',
		),
		array(
			'title'           => 'Pembinaan Operator Crane & Rigging Sertifikasi KEMNAKER RI',
			'kategori'        => 'Operator & Teknis',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Semarang',
			'tanggal_display' => '23 - 26 November 2026',
			'tanggal_start'   => '2026-11-23',
			'cert_badge'      => 'Termasuk SIO & Sertifikat Operator Angkat Angkut KEMNAKER RI',
		),
	);

	$non_sertifikasi_programs = array(
		array(
			'title'           => 'Workshop Penyusunan HIRADC & Manajemen Risiko K3 Perusahaan',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Online',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '12 September 2026',
			'tanggal_start'   => '2026-09-12',
		),
		array(
			'title'           => 'Pelatihan Dasar Keselamatan Kerja Proyek Konstruksi & Sipil',
			'kategori'        => 'Konstruksi & Ketinggian',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '16 - 17 September 2026',
			'tanggal_start'   => '2026-09-16',
		),
		array(
			'title'           => 'Training Implementasi ISO 9001:2015 & ISO 14001:2015 Terpadu',
			'kategori'        => 'Manajemen Mutu',
			'metode'          => 'Online',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '21 - 22 September 2026',
			'tanggal_start'   => '2026-09-21',
		),
		array(
			'title'           => 'In-House Training Tanggap Darurat & Simulasi Evakuasi Gedung',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Bandung',
			'tanggal_display' => '25 September 2026',
			'tanggal_start'   => '2026-09-25',
		),
		array(
			'title'           => 'Pelatihan Investigasi Kecelakaan Kerja (Root Cause Analysis)',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Surabaya',
			'tanggal_display' => '2 - 3 Oktober 2026',
			'tanggal_start'   => '2026-10-02',
		),
		array(
			'title'           => 'Workshop Ergonomi Perkantoran & Pencegahan Penyakit Akibat Kerja',
			'kategori'        => 'Kesehatan Kerja',
			'metode'          => 'Online',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '7 Oktober 2026',
			'tanggal_start'   => '2026-10-07',
		),
		array(
			'title'           => 'Pelatihan Pengelolaan Limbah B3 & Pelaporan PROPER Perusahaan',
			'kategori'        => 'Lingkungan & K3L',
			'metode'          => 'Online',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '13 - 14 Oktober 2026',
			'tanggal_start'   => '2026-10-13',
		),
		array(
			'title'           => 'Training Lock Out Tag Out (LOTO) & Isolasi Energi Berbahaya',
			'kategori'        => 'Operator & Teknis',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Semarang',
			'tanggal_display' => '20 Oktober 2026',
			'tanggal_start'   => '2026-10-20',
		),
		array(
			'title'           => 'Workshop Budaya Keselamatan Kerja (Behavior Based Safety)',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '24 Oktober 2026',
			'tanggal_start'   => '2026-10-24',
		),
		array(
			'title'           => 'Pelatihan Penyusunan Dokumen RKK & SMKK Jasa Konstruksi',
			'kategori'        => 'Konstruksi & Ketinggian',
			'metode'          => 'Online',
			'lokasi'          => 'Bandung',
			'tanggal_display' => '30 Oktober 2026',
			'tanggal_start'   => '2026-10-30',
		),
		array(
			'title'           => 'Training Job Safety Analysis (JSA) untuk Supervisor Lapangan',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Online',
			'lokasi'          => 'Surabaya',
			'tanggal_display' => '4 November 2026',
			'tanggal_start'   => '2026-11-04',
		),
		array(
			'title'           => 'Workshop Kesiapsiagaan Kebakaran & Penggunaan APAR yang Tepat',
			'kategori'        => 'K3 & Safety',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Yogyakarta',
			'tanggal_display' => '10 November 2026',
			'tanggal_start'   => '2026-11-10',
		),
		array(
			'title'           => 'Pelatihan Internal Audit & Tinjauan Manajemen Mutu ISO 9001',
			'kategori'        => 'Manajemen Mutu',
			'metode'          => 'Online',
			'lokasi'          => 'Jakarta',
			'tanggal_display' => '14 November 2026',
			'tanggal_start'   => '2026-11-14',
		),
		array(
			'title'           => 'Training Keselamatan Kerja Laboratorium & Penanganan Bahan Kimia',
			'kategori'        => 'Lingkungan & K3L',
			'metode'          => 'Hybrid',
			'lokasi'          => 'Bandung',
			'tanggal_display' => '18 - 19 November 2026',
			'tanggal_start'   => '2026-11-18',
		),
		array(
			'title'           => 'Workshop Pemeliharaan Alat Berat & Inspeksi Pra-Operasi',
			'kategori'        => 'Operator & Teknis',
			'metode'          => 'Tatap Muka (Offline)',
			'lokasi'          => 'Semarang',
			'tanggal_display' => '25 November 2026',
			'tanggal_start'   => '2026-11-25',
		),
	);

	$items = array();

	foreach ( $sertifikasi_programs as $program ) {
		$items[] = fc_normalize_seed_program( $program, 'Sertifikasi', $default_persyaratan, $default_fasilitas, $default_methods );
	}

	foreach ( $non_sertifikasi_programs as $program ) {
		$items[] = fc_normalize_seed_program( $program, 'Non Sertifikasi', $default_persyaratan, $default_fasilitas, $default_methods );
	}

	return $items;
}

/**
 * Melengkapi struktur data default untuk satu item program pelatihan seeder.
 *
 * @param array<string, mixed> $program             Data dasar program.
 * @param string               $sertifikasi_label   Label jenis sertifikasi.
 * @param array<int, string>   $default_persyaratan Persyaratan default.
 * @param array<int, string>   $default_fasilitas   Fasilitas default.
 * @param array<int, string>   $default_methods     Metode training default.
 * @return array<string, mixed>
 */
function fc_normalize_seed_program( $program, $sertifikasi_label, $default_persyaratan, $default_fasilitas, $default_methods ) {
	$title  = $program['title'];
	$lokasi = $program['lokasi'];
	$tgl    = $program['tanggal_display'];

	if ( empty( $program['content'] ) ) {
		$program['content'] = '<p>Program <strong>' . esc_html( $title ) . '</strong> diselenggarakan oleh PT Fresh Galang Mandiri (Fresh Consultant) untuk meningkatkan kompetensi tenaga kerja dan kepatuhan standar keselamatan kerja di lingkungan perusahaan.</p><p>Peserta akan dibimbing oleh instruktur praktisi berpengalaman dengan kombinasi pemaparan regulasi terkini, studi kasus lapangan, serta evaluasi terukur agar materi dapat langsung diterapkan di tempat kerja.</p>';
	}

	if ( empty( $program['cert_badge'] ) ) {
		$program['cert_badge'] = ( 'Sertifikasi' === $sertifikasi_label )
			? 'Termasuk Sertifikat Kompetensi Resmi (Lulus Ujian Evaluasi)'
			: 'Termasuk E-Certificate / Sertifikat Kehadiran Resmi Fresh Consultant';
	}

	if ( empty( $program['modul_groups'] ) ) {
		$program['modul_groups'] = array(
			array(
				'title' => 'Kelompok Dasar',
				'items' => array(
					'Kebijakan & Peraturan Perundang-Undangan K3 Terkait (2JP)',
					'Dasar-Dasar Identifikasi Bahaya & Pengendalian Risiko (2JP)',
				),
			),
			array(
				'title' => 'Kelompok Inti',
				'items' => array(
					'Standar Operasional Prosedur & Teknis Pelaksanaan Aman (4JP)',
					'Inspeksi, Pemantauan Peralatan Kerja & Studi Kasus Lapangan (4JP)',
					'Penyusunan Rencana Kerja Aman & Dokumentasi K3 (2JP)',
				),
			),
			array(
				'title' => 'Kelompok Penunjang',
				'items' => array(
					'Prosedur Tanggap Darurat & Evaluasi Kompetensi Peserta (2JP)',
				),
			),
		);
	}

	if ( empty( $program['persyaratan'] ) ) {
		$program['persyaratan'] = $default_persyaratan;
	}
	if ( empty( $program['fasilitas'] ) ) {
		$program['fasilitas'] = $default_fasilitas;
	}
	if ( empty( $program['methods'] ) ) {
		$program['methods'] = $default_methods;
	}
	if ( empty( $program['jadwal'] ) ) {
		$program['jadwal'] = array(
			array(
				'tanggal' => $tgl,
				'tempat'  => ( 'Online' === $program['metode'] ) ? 'Zoom Meeting / LMS Fresh Consultant' : 'Training Center Fresh Consultant',
				'kota'    => $lokasi,
			),
		);
	}

	$program['sertifikasi'] = $sertifikasi_label;

	return $program;
}

/**
 * Memastikan term taxonomy ada dan mengembalikan term_id.
 *
 * @param string $term_name Nama term.
 * @param string $taxonomy  Nama taxonomy.
 * @return int
 */
function fc_ensure_term( $term_name, $taxonomy ) {
	$existing = term_exists( $term_name, $taxonomy );
	if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
		return (int) $existing['term_id'];
	}
	if ( is_int( $existing ) ) {
		return $existing;
	}

	$created = wp_insert_term( $term_name, $taxonomy );
	if ( is_wp_error( $created ) ) {
		return 0;
	}

	return (int) $created['term_id'];
}

/**
 * Menjalankan seeding taxonomy, program pelatihan, dan halaman pendaftaran.
 *
 * @param bool $force Jalankan ulang meskipun flag sudah ada (tidak menduplikasi judul yang sudah ada).
 */
function fc_run_initial_seeder( $force = false ) {
	if ( ! $force && FC_SEED_VERSION === get_option( 'fc_seeded_version' ) ) {
		return;
	}

	// Pastikan CPT & taxonomy terdaftar sebelum seeding.
	if ( ! post_type_exists( 'pelatihan' ) || ! taxonomy_exists( 'jenis_sertifikasi' ) ) {
		fc_register_pelatihan_cpt_and_taxonomies();
	}

	// Seed daftar term awal agar semua dropdown filter langsung lengkap.
	$seed_terms = array(
		'kategori_pelatihan' => array( 'K3 & Safety', 'Konstruksi & Ketinggian', 'Manajemen Mutu', 'Lingkungan & K3L', 'Kesehatan Kerja', 'Operator & Teknis' ),
		'metode_pelatihan'   => array( 'Online', 'Tatap Muka (Offline)', 'Hybrid' ),
		'jenis_sertifikasi'  => array( 'Sertifikasi', 'Non Sertifikasi' ),
		'lokasi_pelatihan'   => array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung', 'Semarang' ),
	);

	foreach ( $seed_terms as $taxonomy => $names ) {
		foreach ( $names as $name ) {
			fc_ensure_term( $name, $taxonomy );
		}
	}

	// Seed program pelatihan.
	$items = fc_get_seed_pelatihan_items();
	foreach ( $items as $item ) {
		$slug     = sanitize_title( $item['title'] );
		$existing = get_posts(
			array(
				'post_type'      => 'pelatihan',
				'post_status'    => 'any',
				'name'           => $slug,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'pelatihan',
				'post_title'   => $item['title'],
				'post_name'    => $slug,
				'post_content' => $item['content'],
				'post_excerpt' => wp_trim_words( wp_strip_all_tags( $item['content'] ), 24 ),
				'post_status'  => 'publish',
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			)
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		$term_map = array(
			'kategori_pelatihan' => $item['kategori'],
			'metode_pelatihan'   => $item['metode'],
			'jenis_sertifikasi'  => $item['sertifikasi'],
			'lokasi_pelatihan'   => $item['lokasi'],
		);

		foreach ( $term_map as $tax_name => $term_label ) {
			$term_id = fc_ensure_term( $term_label, $tax_name );
			if ( $term_id > 0 ) {
				wp_set_object_terms( $post_id, array( $term_id ), $tax_name );
			}
		}

		update_post_meta( $post_id, '_fc_cert_badge', $item['cert_badge'] );
		update_post_meta( $post_id, '_fc_tanggal_display', $item['tanggal_display'] );
		update_post_meta( $post_id, '_fc_tanggal_start', $item['tanggal_start'] );
		update_post_meta( $post_id, '_fc_modul_groups', $item['modul_groups'] );
		update_post_meta( $post_id, '_fc_persyaratan', $item['persyaratan'] );
		update_post_meta( $post_id, '_fc_fasilitas', $item['fasilitas'] );
		update_post_meta( $post_id, '_fc_training_methods', $item['methods'] );
		update_post_meta( $post_id, '_fc_jadwal_list', $item['jadwal'] );
	}

	$pendaftaran_url = fc_get_pendaftaran_url();
	$catalog_url     = fc_get_catalog_url();

	$seed_pages = array(
		array(
			'slug'     => 'pendaftaran',
			'title'    => 'Pendaftaran Pelatihan',
			'content'  => '',
			'template' => 'page-pendaftaran.php',
		),
		array(
			'slug'     => 'artikel',
			'title'    => 'Artikel & Wawasan K3',
			'content'  => '
				<p>Kumpulan ringkasan regulasi, panduan keselamatan kerja, dan informasi sertifikasi kompetensi dari tim instruktur <strong>Fresh Consultant (PT Fresh Galang Mandiri)</strong>.</p>
				<div class="fc-info-grid">
					<article class="fc-info-card">
						<span class="fc-info-tag">Regulasi K3</span>
						<h2>Memahami Sertifikasi TKBT Tingkat 2 Sesuai Ketentuan KEMNAKER RI</h2>
						<p>Pekerjaan pada ketinggian termasuk aktivitas berisiko tinggi di sektor konstruksi maupun industri. Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 wajib memahami sistem penahan jatuh kolektif, prosedur moving horizontal/vertikal, serta teknik penyelamatan darurat.</p>
					</article>
					<article class="fc-info-card">
						<span class="fc-info-tag">Manajemen Mutu</span>
						<h2>Peran Auditor Internal SMK3 PP No. 50 Tahun 2012 di Perusahaan</h2>
						<p>Audit internal SMK3 membantu perusahaan mengevaluasi kesesuaian penerapan standar keselamatan dan kesehatan kerja secara berkala sebelum menghadapi audit eksternal maupun sertifikasi ISO 45001:2018.</p>
					</article>
					<article class="fc-info-card">
						<span class="fc-info-tag">Kesehatan Kerja</span>
						<h2>Standar Kesiapsiagaan Petugas P3K di Tempat Kerja</h2>
						<p>Penanganan pertama yang tepat saat insiden kerja sangat menentukan keselamatan pekerja sebelum mendapatkan penanganan medis lanjutan. Setiap perusahaan wajib memiliki petugas P3K berlisensi sesuai rasio jumlah tenaga kerja.</p>
					</article>
				</div>
				<div class="fc-info-cta">
					<a class="fc-btn fc-btn-primary" href="' . esc_url( $catalog_url ) . '">Lihat Semua Program Pelatihan</a>
				</div>
			',
			'template' => '',
		),
		array(
			'slug'     => 'aktivitas',
			'title'    => 'Aktivitas & Layanan Pelatihan',
			'content'  => '
				<p><strong>PT Fresh Galang Mandiri (Fresh Consultant)</strong> menyelenggarakan pembinaan dan sertifikasi K3 secara terjadwal maupun <em>in-house training</em> untuk perusahaan di seluruh Indonesia.</p>
				<div class="fc-info-grid">
					<article class="fc-info-card">
						<span class="fc-info-tag">Offline &amp; Praktik Lapangan</span>
						<h2>Pembinaan &amp; Simulasi Praktik K3</h2>
						<p>Sesi praktik langsung menggunakan peralatan keselamatan standar industri untuk program TKBT, Confined Space, K3 Listrik, Operator Forklift, hingga penanggulangan kebakaran kelas D.</p>
					</article>
					<article class="fc-info-card">
						<span class="fc-info-tag">Online &amp; Hybrid</span>
						<h2>Kelas Interaktif &amp; Uji Kompetensi</h2>
						<p>Pembelajaran interaktif berbasis Zoom &amp; LMS dengan bimbingan praktisi berpengalaman, studi kasus lapangan, serta pendampingan evaluasi hingga penerbitan sertifikat resmi KEMNAKER RI / BNSP.</p>
					</article>
					<article class="fc-info-card">
						<span class="fc-info-tag">Korporasi</span>
						<h2>In-House Training &amp; Konsultasi SMK3 / ISO</h2>
						<p>Program pelatihan khusus yang disesuaikan dengan kebutuhan risiko kerja perusahaan Anda, termasuk pendampingan implementasi SMK3, ISO 9001:2015, dan ISO 45001:2018.</p>
					</article>
				</div>
				<div class="fc-info-cta">
					<a class="fc-btn fc-btn-primary" href="' . esc_url( $pendaftaran_url ) . '">Ajukan Pelatihan / In-House</a>
				</div>
			',
			'template' => '',
		),
	);

	foreach ( $seed_pages as $seed_page ) {
		$existing_page = get_page_by_path( $seed_page['slug'] );
		if ( ! $existing_page ) {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_title'   => $seed_page['title'],
					'post_name'    => $seed_page['slug'],
					'post_status'  => 'publish',
					'post_content' => $seed_page['content'],
				)
			);
			if ( ! is_wp_error( $page_id ) && $page_id && '' !== $seed_page['template'] ) {
				update_post_meta( $page_id, '_wp_page_template', $seed_page['template'] );
			}
		}
	}

	update_option( 'fc_seeded_version', FC_SEED_VERSION );
}

/**
 * Handler aktivasi theme: jalankan seeder dan flush rewrite rules.
 */
function fc_on_theme_activation() {
	fc_run_initial_seeder( true );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_on_theme_activation' );

/**
 * Fallback idempotent bila theme sudah aktif sebelum file seeder ditambahkan.
 */
function fc_maybe_run_initial_seeder() {
	if ( wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}
	if ( FC_SEED_VERSION !== get_option( 'fc_seeded_version' ) ) {
		fc_run_initial_seeder( false );
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'fc_maybe_run_initial_seeder', 20 );
