<?php
/**
 * Template dự phòng chung.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main">
	<div class="landmark-container">
		<?php if ( have_posts() ) : ?>

			<?php if ( is_singular() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</article>
				<?php endwhile; ?>

			<?php else : ?>
				<h1 class="page-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} elseif ( is_archive() ) {
						echo wp_kses_post( get_the_archive_title() );
					} elseif ( is_search() ) {
						/* translators: %s: từ khóa tìm kiếm. */
						printf( esc_html__( 'Kết quả tìm kiếm: %s', 'landmark' ), esc_html( get_search_query() ) );
					} else {
						bloginfo( 'name' );
					}
					?>
				</h1>

				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
						<div class="entry-summary">
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>

				<?php the_posts_pagination(); ?>
			<?php endif; ?>

		<?php else : ?>
			<h1 class="page-title"><?php esc_html_e( 'Không tìm thấy nội dung', 'landmark' ); ?></h1>
			<p><?php esc_html_e( 'Xin lỗi, không có nội dung phù hợp.', 'landmark' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
