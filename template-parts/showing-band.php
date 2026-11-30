<?php
/**
 * Private Showings band (included by footer.php).
 * Copy edited in Appearance → Customize → Private Showings Band.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! get_theme_mod( 'showing_enabled', 1 ) ) {
	return;
}

$showing_eyebrow     = get_theme_mod( 'showing_eyebrow', falcon_trail_showing_default( 'eyebrow' ) );
$showing_title       = get_theme_mod( 'showing_title', falcon_trail_showing_default( 'title' ) );
$showing_text        = get_theme_mod( 'showing_text', falcon_trail_showing_default( 'text' ) );
$showing_agent_name  = get_theme_mod( 'showing_agent_name', falcon_trail_showing_default( 'agent_name' ) );
$showing_agent_role  = get_theme_mod( 'showing_agent_role', falcon_trail_showing_default( 'agent_role' ) );
$showing_phone_label = get_theme_mod( 'showing_phone_label', falcon_trail_showing_default( 'phone_label' ) );
$showing_phone_url   = get_theme_mod( 'showing_phone_url', falcon_trail_showing_default( 'phone_url' ) );
$showing_button_text = get_theme_mod( 'showing_button_text', falcon_trail_showing_default( 'button_text' ) );
$showing_footnote    = get_theme_mod( 'showing_footnote', falcon_trail_showing_default( 'footnote' ) );
$showing_form_content = trim( (string) get_theme_mod( 'showing_form_content', '' ) );
?>

<section id="showing" class="showing-band section--dark" aria-label="<?php esc_attr_e( 'Private showings', 'falcon-trail' ); ?>">
	<div class="container showing-band__inner">

		<div class="showing-band__copy">
			<p class="showing-band__eyebrow"><?php echo esc_html( $showing_eyebrow ); ?></p>
			<h2 class="showing-band__title"><?php echo esc_html( $showing_title ); ?></h2>
			<p class="showing-band__text"><?php echo esc_html( $showing_text ); ?></p>
			<div class="showing-band__agent">
				<strong class="showing-band__agent-name"><?php echo esc_html( $showing_agent_name ); ?></strong>
				<span class="showing-band__agent-role"><?php echo esc_html( $showing_agent_role ); ?></span><br>
				<a class="showing-band__phone" href="<?php echo esc_attr( $showing_phone_url ); ?>"><?php echo esc_html( $showing_phone_label ); ?></a>
			</div>
		</div>

		<?php if ( '' !== $showing_form_content ) : ?>
			<div class="showing-band__form showing-band__form--editor">
				<?php echo do_shortcode( wp_kses_post( $showing_form_content ) ); ?>
			</div>
		<?php else : ?>
			<form class="showing-band__form form-grid" method="post" action="#showing">
				<label class="form-field" for="sf-name"><?php esc_html_e( 'Name', 'falcon-trail' ); ?>
					<input class="form-control" type="text" id="sf-name" name="sf_name">
				</label>
				<label class="form-field" for="sf-phone"><?php esc_html_e( 'Phone', 'falcon-trail' ); ?>
					<input class="form-control" type="tel" id="sf-phone" name="sf_phone">
				</label>
				<label class="form-field" for="sf-email"><?php esc_html_e( 'Email', 'falcon-trail' ); ?>
					<input class="form-control" type="email" id="sf-email" name="sf_email">
				</label>
				<label class="form-field" for="sf-role"><?php esc_html_e( 'I am', 'falcon-trail' ); ?>
					<select class="form-control" id="sf-role" name="sf_role">
						<option><?php esc_html_e( 'Buying for myself', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( 'An agent with a buyer', 'falcon-trail' ); ?></option>
					</select>
				</label>
				<label class="form-field" for="sf-timeframe"><?php esc_html_e( 'Buying timeframe', 'falcon-trail' ); ?>
					<select class="form-control" id="sf-timeframe" name="sf_timeframe">
						<option><?php esc_html_e( 'Within 3 months', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( '3 to 12 months', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( 'More than 12 months', 'falcon-trail' ); ?></option>
					</select>
				</label>
				<label class="form-field" for="sf-preferred"><?php esc_html_e( 'Preferred showing', 'falcon-trail' ); ?>
					<select class="form-control" id="sf-preferred" name="sf_preferred">
						<option><?php esc_html_e( 'A weekday evening', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( 'A Saturday', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( 'A Sunday', 'falcon-trail' ); ?></option>
						<option><?php esc_html_e( 'Any time', 'falcon-trail' ); ?></option>
					</select>
				</label>
				<label class="form-field form-field--wide" for="sf-message"><?php esc_html_e( 'Anything we should know?', 'falcon-trail' ); ?>
					<textarea class="form-control" id="sf-message" name="sf_message" rows="3"></textarea>
				</label>
				<div class="showing-band__actions">
					<button class="btn showing-band__button" type="button"><?php echo esc_html( $showing_button_text ); ?></button>
					<span class="showing-band__footnote"><?php echo esc_html( $showing_footnote ); ?></span>
				</div>
			</form>
		<?php endif; ?>

	</div>
</section>
