<?php
/**
 * Hero template part (front page only).
 *
 * Text, background (color / image / uploaded video / YouTube) and the
 * readability overlay are edited in Appearance → Customize → Front Page Hero.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero         = falcon_trail_hero_setup();
$hero_eyebrow = get_theme_mod( 'hero_eyebrow', __( 'Clayton Mountain · Gordon, Texas', 'falcon-trail' ) );
$hero_title   = get_theme_mod( 'hero_title', __( 'An Hour West. A World Away.', 'falcon-trail' ) );
$hero_caption = get_theme_mod( 'hero_caption', '' );

$overlay_enabled = (bool) get_theme_mod( 'hero_overlay_enabled', 1 );
$overlay_color   = get_theme_mod( 'hero_overlay_color', '#1C1F1E' );
$overlay_pct     = (int) get_theme_mod( 'hero_overlay_opacity', 50 );
$overlay_rgba    = falcon_trail_hex_to_rgba( $overlay_color, $overlay_pct / 100 );

$video_mime = preg_match( '/\.webm(\?|$)/i', $hero['video_file'] ) ? 'video/webm' : 'video/mp4';
?>

<section class="hero hero--bg-<?php echo esc_attr( $hero['type'] ); ?>">

	<?php /* Background layers: only the active type layer renders (CSS). */ ?>
	<div class="hero__bg hero__bg--color"<?php echo 'color' === $hero['type'] ? ' style="background-color:' . esc_attr( $hero['color'] ) . ';"' : ''; ?> aria-hidden="true"></div>

	<div class="hero__bg hero__bg--image"<?php echo $hero['image_url'] ? ' style="background-image:url(\'' . esc_url( $hero['image_url'] ) . '\');"' : ''; ?> aria-hidden="true"></div>

	<div
		class="hero__bg hero__bg--video"
		data-video-source="<?php echo esc_attr( $hero['video_source'] ); ?>"
		<?php echo $hero['poster_url'] ? ' style="background-image:url(\'' . esc_url( $hero['poster_url'] ) . '\');background-size:cover;background-position:center center;"' : ''; ?>
		aria-hidden="true"
	>
		<?php if ( 'file' === $hero['video_source'] && $hero['video_file'] ) : ?>
			<video class="hero__video" autoplay muted loop playsinline preload="metadata"<?php echo $hero['poster_url'] ? ' poster="' . esc_url( $hero['poster_url'] ) . '"' : ''; ?>>
				<source src="<?php echo esc_url( $hero['video_file'] ); ?>" type="<?php echo esc_attr( $video_mime ); ?>">
			</video>
		<?php endif; ?>
		<?php if ( 'youtube' === $hero['video_source'] && $hero['youtube_id'] ) : ?>
			<iframe
				class="hero__youtube"
				title="<?php esc_attr_e( 'Background video', 'falcon-trail' ); ?>"
				src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $hero['youtube_id'] ); ?>?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist=<?php echo esc_attr( $hero['youtube_id'] ); ?>&amp;controls=0&amp;modestbranding=1&amp;rel=0&amp;playsinline=1"
				allow="autoplay; encrypted-media; picture-in-picture"
				tabindex="-1"></iframe>
		<?php endif; ?>
	</div>

	<?php /* User-controlled readability scrim: above media, below copy. */ ?>
	<div class="hero__scrim" style="background-color:<?php echo esc_attr( $overlay_rgba ); ?>;"<?php echo $overlay_enabled ? '' : ' hidden'; ?>></div>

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
