<?php
/**
 * Boarding Pass Cards: wiring.
 *
 * A grid of ticket-style cards (airport codes, route line, title, three facts,
 * then a stub with photo, fare and barcode). Everything on a card is typed or
 * picked in the widget, so it works for day tours, short flights or anything
 * that reads like a boarding pass. No script and no outside request.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_BOARDING_PASS_STYLE = 'iflynepal-boarding-pass';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_boarding_pass_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-boarding-pass-widget.php';

	$widgets_manager->register( new IFly_Nepal_Boarding_Pass_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_boarding_pass_register_widget' );

/**
 * Registers the stylesheet. Elementor prints it only on pages that hold the
 * widget (the widget lists it as a style dependency).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_boarding_pass_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_BOARDING_PASS_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/boarding-pass.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/boarding-pass.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_boarding_pass_register_style' );
