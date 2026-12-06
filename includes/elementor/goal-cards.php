<?php
/**
 * Goal Cards: wiring.
 *
 * A bordered grid of cards, each with an icon, a short need in the visitor's
 * words, a line of text and up to four links. Everything is typed or picked in
 * the widget. No script and no outside request.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_GOAL_CARDS_STYLE = 'iflynepal-goal-cards';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_goal_cards_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-goal-cards-widget.php';

	$widgets_manager->register( new IFly_Nepal_Goal_Cards_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_goal_cards_register_widget' );

/**
 * Registers the stylesheet. Elementor prints it only on pages that hold the
 * widget (the widget lists it as a style dependency).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_goal_cards_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_GOAL_CARDS_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/goal-cards.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/goal-cards.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_goal_cards_register_style' );
