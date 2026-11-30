<?php
/**
 * Hero template part (front page only).
 * Fields are edited in Appearance → Customize → Front Page Hero.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_eyebrow = get_theme_mod( 'hero_eyebrow', __( 'Clayton Mountain · Gordon, Texas', 'falcon-trail' ) );
$hero_title   = get_theme_mod( 'hero_title', __( 'An Hour West. A World Away.', 'falcon-trail' ) );
$hero_caption = get_theme_mod( 'hero_caption', '' );
$hero_image   = falcon_trail_hero_image_url();
?>

<section class="hero"<?php echo $hero_image ? ' style="background-image: url(\'' . esc_url( $hero_image ) . '\');"' : ''; ?>>
	<?php if ( $hero_caption ) : ?>
		<p class="hero__media-note" aria-hidden="true"><?php echo esc_html( $hero_caption ); ?></p>
	<?php endif; ?>

	<div class="hero__overlay">
		<div class="container hero__inner">
			<?php if ( $hero_eyebrow ) : ?>
				<p class="hero__eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $hero_title ) : ?>
				<h1 class="hero__title"><?php echo esc_html( $hero_title ); ?></h1>
			<?php endif; ?>
		</div>
	</div>
</section>
