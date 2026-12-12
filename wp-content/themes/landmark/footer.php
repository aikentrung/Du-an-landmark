<?php
/**
 * Phần chân trang.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer id="colophon" class="site-footer">
	<div class="landmark-container">
		<?php
		/**
		 * Điểm gắn cho plugin (phần B) chèn nội dung đầu footer (ví dụ form liên hệ).
		 */
		do_action( 'landmark_before_footer' );
		?>

		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Menu chân trang', 'landmark' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<p class="site-info">
			<?php
			printf(
				/* translators: 1: năm hiện tại, 2: tên website. */
				esc_html__( '© %1$s %2$s', 'landmark' ),
				esc_html( wp_date( 'Y' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
			?>
		</p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
