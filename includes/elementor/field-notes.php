<?php
/**
 * Field Notes: wiring.
 *
 * A grid of paper cards, each a photo with a number, a place, a name, a Latin
 * name and a line of text, slightly tilted and held by a strip of tape. Made
 * for "wildlife you may see" lists, but every word is typed in the widget, so
 * it suits anything catalogued the same way. No script and no outside request.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_FIELD_NOTES_STYLE = 'iflynepal-field-notes';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_field_notes_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-field-notes-widget.php';

	$widgets_manager->register( new IFly_Nepal_Field_Notes_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_field_notes_register_widget' );

/**
 * Registers the stylesheet (printed only on pages that hold the widget).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_field_notes_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_FIELD_NOTES_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/field-notes.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/field-notes.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_field_notes_register_style' );
