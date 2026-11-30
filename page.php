<?php
/**
 * Default page template (page.php).
 *
 * Same styling concept as the front page: global.css governs elements;
 * page.css supplies interior-page typography and container spacing. When the
 * page is edited with Elementor, the fixed container is removed for a
 * full-width canvas.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="site-main page-main">
	<?php if ( falcon_trail_is_elementor() ) : ?>

		<div class="page-content page-content--elementor">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>

	<?php else : ?>

		<div class="container page-content">
			<header class="entry-header">
				<h1 class="entry-title"><?php the_title(); ?></h1>
			</header>
			<div class="entry-content">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'falcon-trail' ),
						'after'  => '</div>',
					) );
				endwhile;
				?>
			</div>
		</div>

	<?php endif; ?>
</main>

<?php
get_footer();
