<?php
/**
 * Front page template (front-page.php).
 *
 * Header + hero (Customizer-editable) + content area. The section content
 * below the hero is built with Elementor; this template supplies the global
 * design system and an unconstrained canvas when Elementor is active.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main-content" class="site-main front-main">
	<?php get_template_part( 'template-parts/hero' ); ?>

	<div class="page-content <?php echo falcon_trail_is_elementor() ? 'page-content--elementor' : ''; ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
