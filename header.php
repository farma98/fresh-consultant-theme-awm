<?php
/**
 * Header Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#fc-main-content">
	<?php esc_html_e( 'Langsung ke konten utama', 'fresh-consultant' ); ?>
</a>

<header class="fc-site-header" id="fc-site-header">
	<div class="fc-container fc-header-inner">
		<a class="fc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<span class="fc-brand-text"><?php bloginfo( 'name' ); ?></span>
				<?php
			}
			?>
		</a>

		<nav class="fc-nav-desktop" aria-label="<?php esc_attr_e( 'Menu Utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'fc-nav-list',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="fc-main-content" class="fc-site-main">
