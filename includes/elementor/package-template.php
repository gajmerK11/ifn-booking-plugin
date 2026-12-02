<?php
/**
 * Elementor editing for single package pages.
 *
 * A package is a post, so it holds its own Elementor layout the way a page
 * does: every package is edited on its own, and nothing here touches a package
 * that has not been opened in Elementor. Each section of the page is a widget
 * that prints the same template part the plain page does, so the booking aside,
 * the dates and the rest keep their logic and keep reading their copy from the
 * package's own fields. Around them the client can add any native widget, and
 * move, reorder or remove any section.
 *
 * The first time a package is opened in Elementor its layout is pre-filled with
 * every section, in the order and nesting the page has today. Until a package
 * has been saved in Elementor, its page is drawn by the plugin's own template
 * exactly as before.
 *
 * Inert unless Elementor is active.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * The Elementor panel category the package sections are listed under.
 *
 * @since 1.0.0
 */
const IFLYNEPAL_BOOKING_ELEMENTOR_PACKAGE_CATEGORY = 'iflynepal-package';

/**
 * Lets packages be opened in Elementor.
 *
 * Elementor offers its editor on the post types that declare support for it.
 * The registration resets a post type's supports, so this runs after it.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_package_support() {
	if ( did_action( 'elementor/loaded' ) ) {
		add_post_type_support( IFLYNEPAL_PACKAGE_POST_TYPE, 'elementor' );
	}
}
add_action( 'init', 'iflynepal_booking_elementor_package_support', 99 );

/**
 * The sections of a package page, one per widget, in print order.
 *
 * Each has the template part it prints, a title and an icon for the panel, and
 * where it sits in the page's nesting ('place'): at the top level of the page,
 * inside the page body beside the side nav, inside the column of the main
 * content, in the column's main stack, or beside it.
 *
 * The widget name is stored in each package's Elementor data, so a slug must
 * never change once a package uses it.
 *
 * @since 1.0.0
 *
 * @return array<string, array{name: string, slug: string, part: string, label: string, icon: string, place: string}> Keyed by slug.
 */
function iflynepal_booking_elementor_package_sections() {
	$list = array(
		'gallery'     => array( iflynepal_pkg_t( 'Photo gallery' ), 'eicon-gallery-grid', 'top' ),
		'title'       => array( iflynepal_pkg_t( 'Title & at a glance' ), 'eicon-heading', 'top' ),
		'side-nav'    => array( iflynepal_pkg_t( 'Section nav' ), 'eicon-bullet-list', 'body' ),
		'overview'    => array( iflynepal_pkg_t( 'Overview' ), 'eicon-info-box', 'stack' ),
		'itinerary'   => array( iflynepal_pkg_t( 'Itinerary' ), 'eicon-time-line', 'stack' ),
		'dates'       => array( iflynepal_pkg_t( 'Dates & prices' ), 'eicon-calendar', 'stack' ),
		'aside'       => array( iflynepal_pkg_t( 'Price and booking' ), 'eicon-price-table', 'layout' ),
		'packing-map' => array( iflynepal_pkg_t( 'Packing & map' ), 'eicon-google-maps', 'main' ),
		'faqs'        => array( iflynepal_pkg_t( 'FAQs' ), 'eicon-help-o', 'main' ),
		'similar'     => array( iflynepal_pkg_t( 'Similar packages' ), 'eicon-posts-grid', 'top' ),
	);

	$sections = array();

	foreach ( $list as $slug => $info ) {
		$sections[ $slug ] = array(
			'name'  => 'iflynepal-package-' . $slug,
			'slug'  => $slug,
			'part'  => 'parts/package/' . $slug,
			'label' => $info[0],
			'icon'  => $info[1],
			'place' => $info[2],
		);
	}

	return $sections;
}

/**
 * Whether the package being shown should print its Elementor content in place
 * of the plain template's sections.
 *
 * True once the package has been opened and saved in Elementor, and inside the
 * editor's preview so the editor has a canvas to work on.
 *
 * @since 1.0.0
 *
 * @param int $post_id Optional. Package ID. Defaults to the current post.
 * @return bool
 */
function iflynepal_booking_package_renders_elementor( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}

	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();

	if ( ! $post_id || IFLYNEPAL_PACKAGE_POST_TYPE !== get_post_type( $post_id ) ) {
		return false;
	}

	$plugin = \Elementor\Plugin::$instance;

	if ( $plugin->preview->is_preview_mode( $post_id ) ) {
		return true;
	}

	$document = $plugin->documents->get( $post_id );

	// Built with Elementor AND saved with content: a package that only carries the
	// edit-mode flag (opened once, never saved) keeps its plain page.
	return $document && $document->is_built_with_elementor() && iflynepal_booking_elementor_has_saved_layout( $post_id );
}

/**
 * Whether a post has Elementor content stored of its own.
 *
 * The pre-filled starting layout is only ever handed out while someone is
 * editing, so on the live site this reads what was really saved.
 *
 * @since 1.0.0
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function iflynepal_booking_elementor_has_saved_layout( $post_id ) {
	$stored = get_post_meta( (int) $post_id, '_elementor_data', true );

	return ! empty( is_string( $stored ) ? json_decode( $stored, true ) : $stored );
}

/**
 * Whether the current request is someone using the Elementor editor on a post.
 *
 * The editor itself, its preview frame, or its AJAX calls, by a user who may
 * edit that post. Nothing a visitor does counts.
 *
 * @since 1.0.0
 *
 * @param int $post_id Post ID (a revision is fine).
 * @return bool
 */
function iflynepal_booking_elementor_is_editing( $post_id ) {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_post', (int) $post_id ) ) {
		return false;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- only reads which Elementor screen is asked for; the editor does its own checks.
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : '';

	return 'elementor' === $action
		|| isset( $_GET['elementor-preview'] )
		|| ( wp_doing_ajax() && 'elementor_ajax' === $action );
	// phpcs:enable WordPress.Security.NonceVerification.Recommended
}

/**
 * Whether the current front-end request is one the plugin's Elementor support
 * is drawing: a package built in Elementor, a package archive drawn from an
 * Elementor template, or the editor's view of one of those templates.
 *
 * The plugin's stylesheet changes for Elementor are limited to these requests,
 * so any other page built in Elementor is left as it was.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_is_our_request() {
	if ( is_singular( IFLYNEPAL_PACKAGE_POST_TYPE ) ) {
		return iflynepal_booking_package_renders_elementor();
	}

	return '' !== iflynepal_booking_elementor_request_target() || iflynepal_booking_elementor_is_template_preview();
}

/**
 * Tells the theme that its Elementor style support covers this request too.
 *
 * @since 1.0.0
 *
 * @param bool $ours Whether the theme already covers the request.
 * @return bool
 */
function iflynepal_booking_elementor_tell_theme( $ours ) {
	return $ours || iflynepal_booking_elementor_is_our_request();
}
add_filter( 'iflynepal_elementor_is_our_request', 'iflynepal_booking_elementor_tell_theme' );

/**
 * Registers the panel category the package sections are listed under.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function iflynepal_booking_elementor_package_category( $elements_manager ) {
	$elements_manager->add_category(
		IFLYNEPAL_BOOKING_ELEMENTOR_PACKAGE_CATEGORY,
		array(
			'title'  => __( 'Package', 'iflynepal' ),
			'icon'   => 'eicon-folder',
			'active' => true,
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'iflynepal_booking_elementor_package_category' );

/**
 * Registers one widget per package section.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_elementor_package_widgets( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-package-section-widget.php';

	foreach ( iflynepal_booking_elementor_package_sections() as $section ) {
		$widgets_manager->register( new IFly_Nepal_Package_Section_Widget( array(), array( 'section' => $section ) ) );
	}
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_elementor_package_widgets' );

/**
 * One full-width container, with its spacing cleared and an optional class.
 *
 * @since 1.0.0
 *
 * @param string  $id       Element ID.
 * @param string  $title    Navigator title.
 * @param array[] $children Child elements.
 * @param string  $classes  Optional CSS classes the page's own styles hang from.
 * @return array
 */
function iflynepal_booking_elementor_package_container( $id, $title, $children, $classes = '' ) {
	$zero = array(
		'unit'     => 'px',
		'top'      => '0',
		'right'    => '0',
		'bottom'   => '0',
		'left'     => '0',
		'isLinked' => true,
	);

	$settings = array(
		'_title'        => $title,
		'content_width' => 'full',
		'padding'       => $zero,
		'flex_gap'      => array(
			'unit'     => 'px',
			'column'   => '0',
			'row'      => '0',
			'isLinked' => true,
		),
	);

	if ( '' !== $classes ) {
		$settings['css_classes'] = $classes;
	}

	return array(
		'id'       => $id,
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => $settings,
		'elements' => $children,
	);
}

/**
 * A package's starting layout: the page's own nesting, with every section a
 * widget, so the side nav and the booking aside keep their sticky behaviour.
 *
 * The containers carry the classes the page's grid is written against
 * (`iflynepal-pkg-page-body` and so on); see iflynepal_booking_elementor_package_css()
 * for what keeps their layout the same.
 *
 * @since 1.0.0
 *
 * @param int $post_id Package ID.
 * @return array[] Elementor elements.
 */
function iflynepal_booking_elementor_package_layout( $post_id ) {
	$sections = iflynepal_booking_elementor_package_sections();
	$widget   = static function ( $slug ) use ( $post_id, $sections ) {
		return array(
			'id'         => substr( md5( $post_id . $slug . 'widget' ), 0, 7 ),
			'elType'     => 'widget',
			'widgetType' => $sections[ $slug ]['name'],
			'settings'   => array(),
			'elements'   => array(),
		);
	};
	$box      = static function ( $key, $title, $children, $classes = '' ) use ( $post_id ) {
		return iflynepal_booking_elementor_package_container( substr( md5( $post_id . $key ), 0, 7 ), $title, $children, $classes );
	};
	$single   = static function ( $slug ) use ( $box, $widget, $sections ) {
		return $box( $slug, $sections[ $slug ]['label'], array( $widget( $slug ) ) );
	};

	return array(
		$single( 'gallery' ),
		$single( 'title' ),
		$box(
			'body',
			__( 'Page body', 'iflynepal' ),
			array(
				$widget( 'side-nav' ),
				$box(
					'main',
					__( 'Content column', 'iflynepal' ),
					array(
						$box(
							'layout',
							__( 'Content and booking', 'iflynepal' ),
							array(
								$box( 'stack', __( 'Main content', 'iflynepal' ), array( $widget( 'overview' ), $widget( 'itinerary' ), $widget( 'dates' ) ), 'iflynepal-pkg-trip-main' ),
								$widget( 'aside' ),
							),
							'iflynepal-pkg-trip-layout'
						),
						$widget( 'packing-map' ),
						$widget( 'faqs' ),
					),
					'iflynepal-pkg-page-main'
				),
			),
			'iflynepal-pkg-container iflynepal-pkg-page-body'
		),
		$single( 'similar' ),
	);
}

/**
 * Pre-fills a package's Elementor layout the first time it is opened.
 *
 * A package has no Elementor data until it is first saved in Elementor. Without
 * this, opening it would show an empty canvas and saving would replace the page
 * with nothing. The real meta takes over from the first save.
 *
 * Elementor opens a package's autosave instead of the package when the autosave
 * is newer, so an empty autosave is seeded from its package too.
 *
 * @since 1.0.0
 *
 * @param mixed  $value     Value short-circuiting get_metadata(), null by default.
 * @param int    $object_id Post ID.
 * @param string $meta_key  Meta key.
 * @return mixed
 */
function iflynepal_booking_elementor_package_seed( $value, $object_id, $meta_key ) {
	if ( '_elementor_data' !== $meta_key || null !== $value || ! did_action( 'elementor/loaded' ) ) {
		return $value;
	}

	$parent_id  = wp_is_post_revision( $object_id );
	$package_id = $parent_id ? $parent_id : (int) $object_id;

	// Only for packages, and only while someone is editing: visitors and the live page see what was saved.
	if ( IFLYNEPAL_PACKAGE_POST_TYPE !== get_post_type( $package_id ) || ! iflynepal_booking_elementor_is_editing( $package_id ) ) {
		return $value;
	}

	remove_filter( 'get_post_metadata', 'iflynepal_booking_elementor_package_seed', 10 );
	$stored   = get_post_meta( $object_id, '_elementor_data', true );
	$has_data = ! empty( is_string( $stored ) ? json_decode( $stored, true ) : $stored );
	add_filter( 'get_post_metadata', 'iflynepal_booking_elementor_package_seed', 10, 3 );

	if ( $has_data ) {
		return $value;
	}

	return array( wp_json_encode( iflynepal_booking_elementor_package_layout( $package_id ) ) );
}
add_filter( 'get_post_metadata', 'iflynepal_booking_elementor_package_seed', 10, 3 );

/**
 * Keeps the page's grid working when its sections are widgets.
 *
 * On the page the grid's items are the sections themselves, and the side nav and
 * the booking aside are sticky only because of that. A widget wraps its section
 * in an element of its own, so on the live page those wrappers are taken out of
 * the layout (`display: contents`) and the sections are the grid's items again.
 * In the editor they are left as boxes, so each widget can be selected and
 * moved; the layout there is close but not the live one.
 *
 * Elementor's containers also carry layout rules of their own (flex, width,
 * margins) that the page's classes have to win over; the page's classes print
 * after Elementor's, so a plain block display on the two plain wrappers is all
 * that is left to say.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_package_css() {
	if ( ! is_singular( IFLYNEPAL_PACKAGE_POST_TYPE ) || ! iflynepal_booking_package_renders_elementor() ) {
		return;
	}

	wp_add_inline_style(
		'iflynepal-package',
		'.iflynepal-package .iflynepal-pkg-page-main,.iflynepal-package .iflynepal-pkg-trip-main{display:block}' .
		'body:not(.elementor-editor-active) .iflynepal-package :is(.iflynepal-pkg-page-body,.iflynepal-pkg-page-main,.iflynepal-pkg-trip-layout,.iflynepal-pkg-trip-main)>.elementor-widget{display:contents}'
	);
}
add_action( 'wp_enqueue_scripts', 'iflynepal_booking_elementor_package_css', 21 );

/**
 * Whether the current user may open packages in Elementor.
 *
 * Editors and administrators (see iflynepal_booking_elementor_capability()). A
 * package page hosts the booking and enquiry forms and the payment buttons, and
 * Elementor can put any HTML or script on it, so authors and contributors are
 * left out. Everyone who may edit a package keeps editing its fields as before,
 * and the page renders the same for visitors either way.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_package_user_can() {
	return iflynepal_booking_elementor_user_can();
}

/**
 * Stops anyone else opening a package in the Elementor editor.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_package_guard_editor() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads which screen is asked for; the editor does its own checks.
	$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only, as above.
	$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;

	if ( 'elementor' !== $action || ! $post_id || IFLYNEPAL_PACKAGE_POST_TYPE !== get_post_type( $post_id ) ) {
		return;
	}

	if ( ! iflynepal_booking_elementor_package_user_can() ) {
		wp_die( esc_html__( 'You are not allowed to edit a package with Elementor.', 'iflynepal' ), '', array( 'response' => 403 ) );
	}
}
add_action( 'load-post.php', 'iflynepal_booking_elementor_package_guard_editor', 1 );

/**
 * Refuses to save a package from Elementor for anyone else.
 *
 * Covers the save itself, whatever way the editor was reached.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Core\Base\Document $document Document being saved.
 * @return void
 * @throws \Exception When the user may not edit packages in Elementor; Elementor reports it as the save error.
 */
function iflynepal_booking_elementor_package_guard_save( $document ) {
	if ( IFLYNEPAL_PACKAGE_POST_TYPE === get_post_type( $document->get_main_id() ) && ! iflynepal_booking_elementor_package_user_can() ) {
		throw new \Exception( esc_html__( 'You are not allowed to edit a package with Elementor.', 'iflynepal' ) );
	}
}
add_action( 'elementor/document/before_save', 'iflynepal_booking_elementor_package_guard_save' );

/**
 * Leaves the "Edit with Elementor" link out of the admin bar on a package for
 * anyone who may not use it.
 *
 * @since 1.0.0
 *
 * @param array $settings Admin bar settings.
 * @return array
 */
function iflynepal_booking_elementor_package_admin_bar( $settings ) {
	if ( is_singular( IFLYNEPAL_PACKAGE_POST_TYPE ) && ! iflynepal_booking_elementor_package_user_can() ) {
		unset( $settings['elementor_edit_page'] );
	}

	return $settings;
}
add_filter( 'elementor/frontend/admin_bar/settings', 'iflynepal_booking_elementor_package_admin_bar', 99 );

/**
 * Leaves "Edit with Elementor" out of the package list's row actions for anyone
 * who may not use it.
 *
 * @since 1.0.0
 *
 * @param string[] $actions Row actions.
 * @param WP_Post  $post    Post.
 * @return string[]
 */
function iflynepal_booking_elementor_package_row_actions( $actions, $post ) {
	if ( IFLYNEPAL_PACKAGE_POST_TYPE === $post->post_type && ! iflynepal_booking_elementor_package_user_can() ) {
		unset( $actions['edit_with_elementor'] );
	}

	return $actions;
}
add_filter( 'post_row_actions', 'iflynepal_booking_elementor_package_row_actions', 99, 2 );
