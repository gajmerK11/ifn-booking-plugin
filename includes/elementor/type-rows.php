<?php
/**
 * Package Type Rows: wiring and data helpers.
 *
 * The widget draws a list of rows, one per chosen package type (a child such as
 * "Ayurveda" under "Retreat"). Each row takes its image, title and archive link
 * from the package type itself, the count from the published packages filed
 * under it, and the rest from words the editor types. Unlike the archive
 * section widgets it is available on any page or template, so the SEO team can
 * add it wherever a "styles of X" list is wanted.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor panel group the widget is listed under (the theme's "iFly Nepal").
 */
const IFLYNEPAL_BOOKING_TYPE_ROWS_CATEGORY = 'iflynepal';

/**
 * Stylesheet handle.
 */
const IFLYNEPAL_BOOKING_TYPE_ROWS_STYLE = 'iflynepal-type-rows';

/**
 * Makes sure the panel group exists even when the theme is switched.
 *
 * The theme registers the same group; Elementor keeps one entry per name, so
 * this only fills the gap when the theme has not.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function iflynepal_booking_type_rows_register_category( $elements_manager ) {
	if ( array_key_exists( IFLYNEPAL_BOOKING_TYPE_ROWS_CATEGORY, $elements_manager->get_categories() ) ) {
		return;
	}

	$elements_manager->add_category(
		IFLYNEPAL_BOOKING_TYPE_ROWS_CATEGORY,
		array(
			'title' => __( 'iFly Nepal', 'iflynepal' ),
			'icon'  => 'eicon-folder',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'iflynepal_booking_type_rows_register_category', 20 );

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_type_rows_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-type-rows-widget.php';

	$widgets_manager->register( new IFly_Nepal_Type_Rows_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_type_rows_register_widget' );

/**
 * Registers the stylesheet. Elementor prints it only on pages that hold the
 * widget (the widget lists it as a style dependency), so no other page pays
 * for it.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_type_rows_register_style() {
	wp_register_style(
		IFLYNEPAL_BOOKING_TYPE_ROWS_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/type-rows.css',
		array(),
		iflynepal_booking_asset_version( 'assets/css/type-rows.css' )
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_type_rows_register_style' );

/**
 * The package types an editor may pick, as a dropdown list.
 *
 * Every type that has a parent (a "child") is offered, labelled with its path
 * ("Retreat › Ayurveda"). While editing an archive template of one package
 * type, the list is narrowed to that type's own descendants; when that leaves
 * nothing, the full list is shown so the widget is never a dead end.
 *
 * @since 1.0.0
 *
 * @return array<int,string> Term ID => label.
 */
function iflynepal_booking_type_rows_choices() {
	$terms = get_terms(
		array(
			'taxonomy'   => IFLYNEPAL_PACKAGE_TAXONOMY,
			'hide_empty' => false,
		)
	);

	if ( ! is_array( $terms ) ) {
		return array();
	}

	$by_id = array();

	foreach ( $terms as $term ) {
		$by_id[ $term->term_id ] = $term;
	}

	$context = 0;

	if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor ) {
		$parsed = iflynepal_booking_elementor_parse_target(
			iflynepal_booking_elementor_template_target( (int) \Elementor\Plugin::$instance->editor->get_post_id() )
		);

		if ( $parsed && 'term' === $parsed['kind'] ) {
			$context = (int) $parsed['term']->term_id;
		}
	}

	$all    = array();
	$scoped = array();

	foreach ( $by_id as $term_id => $term ) {
		if ( $term->parent <= 0 ) {
			continue;
		}

		$path = array( wp_specialchars_decode( $term->name, ENT_QUOTES ) );

		foreach ( get_ancestors( $term_id, IFLYNEPAL_PACKAGE_TAXONOMY, 'taxonomy' ) as $ancestor_id ) {
			if ( isset( $by_id[ $ancestor_id ] ) ) {
				array_unshift( $path, wp_specialchars_decode( $by_id[ $ancestor_id ]->name, ENT_QUOTES ) );
			}
		}

		$label = implode( ' › ', $path );

		$all[ $term_id ] = $label;

		if ( $context && in_array( $context, get_ancestors( $term_id, IFLYNEPAL_PACKAGE_TAXONOMY, 'taxonomy' ), true ) ) {
			$scoped[ $term_id ] = $label;
		}
	}

	$choices = $scoped ? $scoped : $all;

	asort( $choices, SORT_NATURAL | SORT_FLAG_CASE );

	return $choices;
}

/**
 * How many published packages are filed under a package type.
 *
 * Counts the whole branch, sub-types included, which is the rule the archive's
 * own filter uses, so the number on a row agrees with the cards on the archive
 * it links to. Drafts, private and trashed packages are never counted.
 *
 * @since 1.0.0
 *
 * @param int $term_id Package type.
 * @return int Number of published packages.
 */
function iflynepal_booking_type_rows_count( $term_id ) {
	static $cache = array();

	$term_id = absint( $term_id );

	if ( isset( $cache[ $term_id ] ) ) {
		return $cache[ $term_id ];
	}

	$query = new WP_Query(
		array(
			'post_type'              => IFLYNEPAL_PACKAGE_POST_TYPE,
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => false,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'tax_query'              => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- one indexed term lookup per row, cached for the request.
				array(
					'taxonomy'         => IFLYNEPAL_PACKAGE_TAXONOMY,
					'field'            => 'term_id',
					'terms'            => array( $term_id ),
					'include_children' => true,
				),
			),
		)
	);

	$cache[ $term_id ] = (int) $query->found_posts;

	return $cache[ $term_id ];
}

/**
 * Hands the editor every package type's name, so a closed row can show the
 * name of the type it points at (the repeater label reads
 * window.iflynepalTypeNames[ term id ]).
 *
 * Printed as JSON with the tag and ampersand escapes on, which keeps a name
 * from ever closing the script element.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_type_rows_editor_names() {
	$terms = get_terms(
		array(
			'taxonomy'   => IFLYNEPAL_PACKAGE_TAXONOMY,
			'hide_empty' => false,
		)
	);

	$names = array();

	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$names[ (string) $term->term_id ] = wp_specialchars_decode( $term->name, ENT_QUOTES );
	}

	// A handle of its own (no file), so the names do not depend on when Elementor registers its scripts.
	wp_register_script( 'iflynepal-type-rows-editor', false, array(), IFLYNEPAL_BOOKING_VERSION, true );
	wp_enqueue_script( 'iflynepal-type-rows-editor' );
	wp_add_inline_script(
		'iflynepal-type-rows-editor',
		'window.iflynepalTypeNames = ' . wp_json_encode( (object) $names, JSON_HEX_TAG | JSON_HEX_AMP ) . ';'
	);
}
add_action( 'elementor/editor/after_enqueue_scripts', 'iflynepal_booking_type_rows_editor_names' );
