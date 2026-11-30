<?php
/**
 * Fallback template (blog index / archives / single posts).
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="site-main page-main">
	<div class="container page-content">
		<?php if ( have_posts() ) : ?>

			<header class="entry-header">
				<h1 class="entry-title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} elseif ( is_archive() ) {
						the_archive_title();
					} elseif ( is_search() ) {
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Search results: %s', 'falcon-trail' ),
							'<span>' . get_search_query() . '</span>'
						);
					} else {
						esc_html_e( 'Latest posts', 'falcon-trail' );
					}
					?>
				</h1>
			</header>

			<div class="entry-content">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'loop-item' ); ?>>
						<h2 class="loop-item__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="loop-item__excerpt"><?php the_excerpt(); ?></div>
					</article>
					<?php
				endwhile;

				the_posts_navigation();
				?>
			</div>

		<?php else : ?>

			<header class="entry-header"><h1 class="entry-title"><?php esc_html_e( 'Nothing found', 'falcon-trail' ); ?></h1></header>
			<div class="entry-content">
				<p><?php esc_html_e( 'It looks like nothing was found here. Try a search.', 'falcon-trail' ); ?></p>
				<?php get_search_form(); ?>
			</div>

		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
