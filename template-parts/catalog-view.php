<?php
/**
 * Template Part: Tampilan Katalog Program Pelatihan (Design 1.1)
 * Dipakai bersama oleh front-page.php, archive-pelatihan.php, taxonomy, dan search.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Ambil nilai filter awal dari URL / taxonomy archive / search query.
$initial_search      = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : get_search_query();
$initial_kategori    = isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : '';
$initial_metode      = isset( $_GET['metode'] ) ? sanitize_title( wp_unslash( $_GET['metode'] ) ) : '';
$initial_sertifikasi = isset( $_GET['sertifikasi'] ) ? sanitize_title( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$initial_lokasi      = isset( $_GET['lokasi'] ) ? sanitize_title( wp_unslash( $_GET['lokasi'] ) ) : '';
$initial_sort        = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'terbaru';

if ( is_tax( 'kategori_pelatihan' ) ) {
	$initial_kategori = get_queried_object()->slug;
} elseif ( is_tax( 'metode_pelatihan' ) ) {
	$initial_metode = get_queried_object()->slug;
} elseif ( is_tax( 'jenis_sertifikasi' ) ) {
	$initial_sertifikasi = get_queried_object()->slug;
} elseif ( is_tax( 'lokasi_pelatihan' ) ) {
	$initial_lokasi = get_queried_object()->slug;
}

$paged_sert = isset( $_GET['paged_sert'] ) ? max( 1, absint( $_GET['paged_sert'] ) ) : 1;
$paged_non  = isset( $_GET['paged_non'] ) ? max( 1, absint( $_GET['paged_non'] ) ) : 1;

$base_filters = array(
	'search'   => $initial_search,
	'kategori' => $initial_kategori,
	'metode'   => $initial_metode,
	'lokasi'   => $initial_lokasi,
	'sort'     => $initial_sort,
);

$query_sert = new WP_Query( fc_build_pelatihan_query_args( 'sertifikasi', array_merge( $base_filters, array( 'paged' => $paged_sert ) ), 6 ) );
$query_non  = new WP_Query( fc_build_pelatihan_query_args( 'non-sertifikasi', array_merge( $base_filters, array( 'paged' => $paged_non ) ), 6 ) );

$terms_kategori    = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$terms_metode      = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$terms_sertifikasi = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$terms_lokasi      = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$hero_bg = FC_THEME_URI . '/assets/images/hero-training.svg';
?>

<!-- HERO SECTION -->
<section class="fc-hero" style="background-image: url('<?php echo esc_url( $hero_bg ); ?>');">
	<div class="fc-hero-overlay" aria-hidden="true"></div>
	<div class="fc-container fc-hero-content">
		<p class="fc-hero-eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
		<h1 class="fc-hero-title">
			<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?>
		</h1>
	</div>
</section>

<!-- FILTER & SEARCH BAR -->
<section class="fc-catalog-controls" id="katalog-pelatihan">
	<div class="fc-container">
		<form class="fc-filter-form" id="fc-catalog-filter-form" method="get" action="<?php echo esc_url( fc_get_catalog_url() ); ?>">
			<div class="fc-search-row">
				<div class="fc-search-input-wrap">
					<svg class="fc-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
						<circle cx="11" cy="11" r="8"></circle>
						<path d="M21 21l-4.35-4.35"></path>
					</svg>
					<input
						type="search"
						id="fc-filter-search"
						name="q"
						value="<?php echo esc_attr( $initial_search ); ?>"
						placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
						autocomplete="off"
					/>
				</div>
				<button type="submit" class="fc-btn fc-btn-primary fc-search-submit">
					<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
				</button>
			</div>

			<div class="fc-filter-pills">
				<div class="fc-select-wrap">
					<select id="fc-filter-kategori" name="kategori" aria-label="<?php esc_attr_e( 'Filter Kategori', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_kategori ) ) : ?>
							<?php foreach ( $terms_kategori as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $initial_kategori, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-wrap">
					<select id="fc-filter-metode" name="metode" aria-label="<?php esc_attr_e( 'Filter Metode', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_metode ) ) : ?>
							<?php foreach ( $terms_metode as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $initial_metode, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-wrap">
					<select id="fc-filter-sertifikasi" name="sertifikasi" aria-label="<?php esc_attr_e( 'Filter Sertifikasi', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_sertifikasi ) ) : ?>
							<?php foreach ( $terms_sertifikasi as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $initial_sertifikasi, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-wrap">
					<select id="fc-filter-lokasi" name="lokasi" aria-label="<?php esc_attr_e( 'Filter Lokasi', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_lokasi ) ) : ?>
							<?php foreach ( $terms_lokasi as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $initial_lokasi, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-wrap">
					<select id="fc-filter-sort" name="sort" aria-label="<?php esc_attr_e( 'Urutkan', 'fresh-consultant' ); ?>">
						<option value="terbaru" <?php selected( $initial_sort, 'terbaru' ); ?>><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
						<option value="az" <?php selected( $initial_sort, 'az' ); ?>><?php esc_html_e( 'Judul (A - Z)', 'fresh-consultant' ); ?></option>
						<option value="za" <?php selected( $initial_sort, 'za' ); ?>><?php esc_html_e( 'Judul (Z - A)', 'fresh-consultant' ); ?></option>
						<option value="jadwal" <?php selected( $initial_sort, 'jadwal' ); ?>><?php esc_html_e( 'Jadwal Terdekat', 'fresh-consultant' ); ?></option>
					</select>
				</div>

				<button type="button" id="fc-reset-filters" class="fc-reset-btn" <?php echo ( '' === $initial_search && '' === $initial_kategori && '' === $initial_metode && '' === $initial_sertifikasi && '' === $initial_lokasi && 'terbaru' === $initial_sort ) ? 'hidden' : ''; ?>>
					<?php esc_html_e( 'Reset Filter', 'fresh-consultant' ); ?>
				</button>
			</div>
		</form>
	</div>
</section>

<!-- SECTION 1: SERTIFIKASI -->
<section
	class="fc-catalog-section fc-section-sertifikasi"
	id="section-sertifikasi"
	<?php echo ( 'non-sertifikasi' === $initial_sertifikasi ) ? 'hidden' : ''; ?>
>
	<div class="fc-container">
		<div class="fc-section-header">
			<h2 class="fc-section-title"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>
			<span class="fc-section-count" id="fc-count-sertifikasi">
				<?php echo esc_html( sprintf( _n( '%d program', '%d program', (int) $query_sert->found_posts, 'fresh-consultant' ), (int) $query_sert->found_posts ) ); ?>
			</span>
		</div>

		<div class="fc-cards-grid" id="fc-grid-sertifikasi" data-section="sertifikasi">
			<?php echo fc_render_pelatihan_grid_html( $query_sert ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<div class="fc-pagination-wrap" id="fc-pagination-sertifikasi">
			<?php echo fc_render_section_pagination_html( $paged_sert, (int) $query_sert->max_num_pages, 'sertifikasi', 'paged_sert' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>

<!-- SECTION 2: NON SERTIFIKASI -->
<section
	class="fc-catalog-section fc-section-non-sertifikasi"
	id="section-non-sertifikasi"
	<?php echo ( 'sertifikasi' === $initial_sertifikasi ) ? 'hidden' : ''; ?>
>
	<div class="fc-container">
		<div class="fc-section-header">
			<h2 class="fc-section-title"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>
			<span class="fc-section-count" id="fc-count-non-sertifikasi">
				<?php echo esc_html( sprintf( _n( '%d program', '%d program', (int) $query_non->found_posts, 'fresh-consultant' ), (int) $query_non->found_posts ) ); ?>
			</span>
		</div>

		<div class="fc-cards-grid" id="fc-grid-non-sertifikasi" data-section="non-sertifikasi">
			<?php echo fc_render_pelatihan_grid_html( $query_non ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<div class="fc-pagination-wrap" id="fc-pagination-non-sertifikasi">
			<?php echo fc_render_section_pagination_html( $paged_non, (int) $query_non->max_num_pages, 'non-sertifikasi', 'paged_non' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>

	<div class="fc-bg-rings" aria-hidden="true"></div>
</section>
