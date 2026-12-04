<?php
/**
 * Comparison Table: wiring.
 *
 * A real HTML table the SEO team can fill in without code: columns are set in
 * the widget, each row is one line of words per cell. It is plain table markup
 * (caption, header cells, row headers) so search engines and AI tools can read
 * it, and it scrolls sideways inside its own box on narrow screens. No script
 * and no outside request.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_COMPARISON_TABLE_STYLE = 'iflynepal-comparison-table';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_comparison_table_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-comparison-table-widget.php';

	$widgets_manager->register( new IFly_Nepal_Comparison_Table_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_comparison_table_register_widget' );

/**
 * Registers the stylesheet. Elementor prints it only on pages that hold the
 * widget (the widget lists it as a style dependency).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_comparison_table_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_COMPARISON_TABLE_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/comparison-table.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/comparison-table.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_comparison_table_register_style' );

/**
 * A colour picked in the editor, or an empty string when it is not a plain colour.
 *
 * Only hex, rgb(a) and Elementor global-colour variables pass, so the value is
 * safe inside a style attribute.
 *
 * @since 1.0.0
 *
 * @param string $value Colour from a colour control.
 * @return string
 */
function iflynepal_booking_comparison_table_safe_color( $value ) {
	$value = trim( (string) $value );

	if ( preg_match( '/^#[0-9a-f]{3,8}$/i', $value )
		|| preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/i', $value )
		|| preg_match( '/^var\(--e-global-color-[a-z0-9]+\)$/i', $value ) ) {
		return $value;
	}

	return '';
}
