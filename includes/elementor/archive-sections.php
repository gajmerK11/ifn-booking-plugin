<?php
/**
 * Package archive sections, as Elementor sees them.
 *
 * The archives are drawn from template parts (templates/parts/archive/), one per
 * section, each reading its copy from the package type's own fields. This file
 * lists those parts as the sections an Elementor Archive template is built
 * from, and answers the questions the rest of the Elementor code asks about
 * them: which archive is this, which template belongs to it, which sections it
 * may hold.
 *
 * Nothing here needs Elementor to be loaded, so the plugin can include it
 * whether or not Elementor is installed.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key on an Elementor template that says which archive it belongs to.
 *
 * Its value is a target: 'all' for /packages/, 'term-{ID}' for one package type
 * or category. Never taken from a request without being parsed first, see
 * iflynepal_booking_elementor_parse_target().
 *
 * @since 1.0.0
 */
const IFLYNEPAL_BOOKING_ELEMENTOR_TARGET_META = '_iflynepal_archive_target';

/**
 * The Elementor widget category the archive sections are listed under.
 *
 * @since 1.0.0
 */
const IFLYNEPAL_BOOKING_ELEMENTOR_CATEGORY = 'iflynepal-archive';

/**
 * Every archive section, one per widget.
 *
 * The package type sections come straight from the archive content model, so a
 * section added there becomes a widget without anybody remembering to list it
 * here. /packages/ has two sections of its own, which it has no content model
 * for.
 *
 * The widget name is stored in each template's Elementor data, so a slug must
 * never change once a template uses it.
 *
 * @since 1.0.0
 *
 * @return array<string, array{name: string, slug: string, part: string, label: string, icon: string, scope: string}> Keyed by widget name.
 */
function iflynepal_booking_elementor_archive_sections() {
	$icons = array(
		'hero'         => 'eicon-header',
		'listing'      => 'eicon-gallery-grid',
		'benefits'     => 'eicon-bullet-list',
		'plans'        => 'eicon-price-table',
		'departures'   => 'eicon-calendar',
		'compare'      => 'eicon-table',
		'testimonials' => 'eicon-testimonial',
		'faq'          => 'eicon-help-o',
		'final'        => 'eicon-call-to-action',
	);

	$sections = array();

	foreach ( iflynepal_package_type_archive_schema() as $key => $section ) {
		$name = 'iflynepal-archive-' . $key;

		$sections[ $name ] = array(
			'name'  => $name,
			'slug'  => $key,
			'part'  => 'parts/archive/' . $key,
			'label' => $section['label'],
			'icon'  => isset( $icons[ $key ] ) ? $icons[ $key ] : 'eicon-folder',
			'scope' => 'term',
		);
	}

	$sections['iflynepal-archive-all-hero'] = array(
		'name'  => 'iflynepal-archive-all-hero',
		'slug'  => 'all-hero',
		'part'  => 'parts/archive/all-hero',
		'label' => __( 'Packages hero', 'iflynepal' ),
		'icon'  => 'eicon-header',
		'scope' => 'all',
	);

	$sections['iflynepal-archive-all-bands'] = array(
		'name'  => 'iflynepal-archive-all-bands',
		'slug'  => 'all-bands',
		'part'  => 'parts/archive/all-bands',
		'label' => __( 'Package types', 'iflynepal' ),
		'icon'  => 'eicon-gallery-grid',
		'scope' => 'all',
	);

	return $sections;
}

/**
 * Reads a target string: 'all', or 'term-{ID}' for a package type or category.
 *
 * Anything else, or a term that is not a package type, is refused. This is the
 * one place a request-supplied target is trusted, and only after it has been
 * matched this strictly.
 *
 * @since 1.0.0
 *
 * @param mixed $target Target string.
 * @return array{kind: string, term: ?WP_Term}|null Parsed target, or null when invalid.
 */
function iflynepal_booking_elementor_parse_target( $target ) {
	if ( ! is_string( $target ) ) {
		return null;
	}

	if ( 'all' === $target ) {
		return array(
			'kind' => 'all',
			'term' => null,
		);
	}

	if ( 1 !== preg_match( '/^term-([1-9][0-9]*)$/', $target, $matches ) ) {
		return null;
	}

	$term = get_term( (int) $matches[1], IFLYNEPAL_PACKAGE_TAXONOMY );

	if ( ! $term instanceof WP_Term ) {
		return null;
	}

	return array(
		'kind' => 'term',
		'term' => $term,
	);
}

/**
 * The target of the archive the visitor is on.
 *
 * @since 1.0.0
 *
 * @return string Target, or '' when this is not one of the package archives.
 */
function iflynepal_booking_elementor_request_target() {
	if ( is_tax( IFLYNEPAL_PACKAGE_TAXONOMY ) ) {
		$term = get_queried_object();

		return $term instanceof WP_Term ? 'term-' . $term->term_id : '';
	}

	if ( is_post_type_archive( IFLYNEPAL_PACKAGE_POST_TYPE ) ) {
		return 'all';
	}

	return '';
}

/**
 * The widget slugs an archive may hold, in the order it prints them.
 *
 * A top-level type holds every content-model section, a category holds the hero
 * and the grid; that rule is the content model's own, so it is asked rather
 * than repeated. /packages/ holds its two.
 *
 * @since 1.0.0
 *
 * @param array{kind: string, term: ?WP_Term} $parsed Parsed target.
 * @return string[] Section slugs.
 */
function iflynepal_booking_elementor_target_slugs( $parsed ) {
	if ( 'all' === $parsed['kind'] ) {
		return array( 'all-hero', 'all-bands' );
	}

	return iflynepal_booking_archive_sections( $parsed['term'] );
}

/**
 * The Elementor template that belongs to a target.
 *
 * @since 1.0.0
 *
 * @param string $target Target string.
 * @return int Template ID, or 0 when none exists yet.
 */
function iflynepal_booking_elementor_find_template( $target ) {
	$found = get_posts(
		array(
			'post_type'        => 'elementor_library',
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'meta_key'         => IFLYNEPAL_BOOKING_ELEMENTOR_TARGET_META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one lookup, on an admin click.
			'meta_value'       => $target, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- one lookup, on an admin click.
			'numberposts'      => 1,
			'fields'           => 'ids',
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'suppress_filters' => true,
		)
	);

	return $found ? (int) $found[0] : 0;
}

/**
 * The target of the template being edited, or rendered while it is previewed.
 *
 * @since 1.0.0
 *
 * @param int $post_id Template ID.
 * @return string Target, or '' when the post is not one of these templates.
 */
function iflynepal_booking_elementor_template_target( $post_id ) {
	$post_id = (int) $post_id;

	if ( ! $post_id || 'elementor_library' !== get_post_type( $post_id ) ) {
		return '';
	}

	$target = get_post_meta( $post_id, IFLYNEPAL_BOOKING_ELEMENTOR_TARGET_META, true );

	return is_string( $target ) ? $target : '';
}

/**
 * The package type the archive sections should draw, right now.
 *
 * On the live archive this is the queried term. In the Elementor editor the
 * preview is a query switched to the term the template is for, which sets the
 * queried object too; the template's own target is the fallback if it does not.
 *
 * @since 1.0.0
 *
 * @return WP_Term|null
 */
function iflynepal_booking_elementor_current_term() {
	$queried = get_queried_object();

	if ( $queried instanceof WP_Term && IFLYNEPAL_PACKAGE_TAXONOMY === $queried->taxonomy ) {
		return $queried;
	}

	$parsed = iflynepal_booking_elementor_parse_target( iflynepal_booking_elementor_template_target( get_the_ID() ) );

	return $parsed && 'term' === $parsed['kind'] ? $parsed['term'] : null;
}

/**
 * Whether this request is the Elementor editor's view of a package archive
 * template.
 *
 * There the main query is the template post itself, not the archive it stands
 * for, so the checks the plugin uses to decide "this is a package archive"
 * all say no. The catalogue stylesheet asks this as well, or the sections in
 * the editor would be drawn unstyled.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_is_template_preview() {
	return is_singular( 'elementor_library' ) && '' !== iflynepal_booking_elementor_template_target( get_queried_object_id() );
}

/**
 * The capability that lets someone use Elementor on the package archives and the
 * single package pages: opening them in the editor, creating an archive's
 * template, and saving.
 *
 * Editors, and administrators above them, by default. That is the role that edits
 * the site's content; authors and contributors are left out. A site that wants
 * it tighter or looser changes it with the filter.
 *
 * @since 1.0.0
 *
 * @return string Capability name.
 */
function iflynepal_booking_elementor_capability() {
	/**
	 * Filters the capability that allows Elementor on package archives and packages.
	 *
	 * @since 1.0.0
	 *
	 * @param string $capability Capability name. Default 'edit_others_posts'.
	 */
	return (string) apply_filters( 'iflynepal_booking_elementor_capability', 'edit_others_posts' );
}

/**
 * Whether the current user may use Elementor on the package archives and the
 * single package pages.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_user_can() {
	return current_user_can( iflynepal_booking_elementor_capability() );
}
