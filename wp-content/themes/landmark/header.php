<?php
/**
 * Phần đầu trang.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Chuyển đến nội dung', 'landmark' ); ?></a>

<header id="masthead" class="site-header">
	<div class="landmark-container">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			}

			// Tên site dùng <p>: <h1> duy nhất của mỗi trang nằm trong template nội dung.
			?>
			<p class="site-title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			</p>
			<?php
			$landmark_description = get_bloginfo( 'description', 'display' );
			if ( $landmark_description ) :
				?>
				<p class="site-description"><?php echo esc_html( $landmark_description ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Menu chính', 'landmark' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'depth'          => 2,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
	<?php
	/**
	 * Điểm gắn cho plugin (phần B) chèn nội dung ngay sau header.
	 */
	do_action( 'landmark_after_header' );
	?>
</header>
