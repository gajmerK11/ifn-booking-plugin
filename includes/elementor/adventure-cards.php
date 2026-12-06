<?php
/**
 * Adventure Cards: wiring and data helpers.
 *
 * Wide cards for single packages: photo, a badge, the title, a short text, a
 * row of facts (length, region, effort meter), the price and a "view" prompt.
 * Each card picks one package. Its link, photo, title, badge, length, place,
 * price and summary come from the package's own card fields; anything typed in
 * the widget replaces them for that card. The effort meter has no home on the
 * package, so it is picked on the card. Nothing is added to the package editor.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_ADVENTURE_CARDS_STYLE = 'iflynepal-adventure-cards';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_adventure_cards_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-adventure-cards-widget.php';

	$widgets_manager->register( new IFly_Nepal_Adventure_Cards_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_adventure_cards_register_widget' );

/**
 * Registers the stylesheet (printed only on pages that hold the widget).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_adventure_cards_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_ADVENTURE_CARDS_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/adventure-cards.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/adventure-cards.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_adventure_cards_register_style' );

/**
 * Titles of the published packages, by ID, for the dropdown and the panel labels.
 *
 * @since 1.0.0
 *
 * @return array<int,string> Package ID => title.
 */
function iflynepal_booking_adventure_cards_packages() {
	static $cache = null;

	if ( null !== $cache ) {
		return $cache;
	}

	$ids = get_posts(
		array(
			'post_type'              => IFLYNEPAL_PACKAGE_POST_TYPE,
			'post_status'            => 'publish',
			'posts_per_page'         => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- titles only, one query, cached for the request.
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$cache = array();

	foreach ( $ids as $id ) {
		$cache[ (int) $id ] = wp_specialchars_decode( get_the_title( $id ), ENT_QUOTES );
	}

	return $cache;
}

/**
 * Hands the editor every package title, so a closed card shows which package it
 * points at (the repeater label reads window.iflynepalPackageNames[ id ]).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_adventure_cards_editor_names() {
	$names = array();

	foreach ( iflynepal_booking_adventure_cards_packages() as $id => $title ) {
		$names[ (string) $id ] = $title;
	}

	wp_register_script( 'iflynepal-adventure-cards-editor', false, array(), IFLYNEPAL_BOOKING_VERSION, true );
	wp_enqueue_script( 'iflynepal-adventure-cards-editor' );
	wp_add_inline_script(
		'iflynepal-adventure-cards-editor',
		'window.iflynepalPackageNames = ' . wp_json_encode( (object) $names, JSON_HEX_TAG | JSON_HEX_AMP ) . ';'
	);
}
add_action( 'elementor/editor/after_enqueue_scripts', 'iflynepal_booking_adventure_cards_editor_names' );
