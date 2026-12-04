<?php
/**
 * Elementor editing for the package archives.
 *
 * An archive has no post of its own, so it cannot hold an Elementor layout the
 * way a page does. Elementor Pro's Theme Builder fixes that with Archive
 * templates that apply to an archive by condition, and replace the plugin's
 * archive template when one is published. This file makes that one click for
 * the client: an "Edit with Elementor" link on each package archive that finds
 * the archive's template, or on the first click creates it, already holding
 * the archive's own sections in the order they print today, and opens it.
 *
 * Every package type and category has a template of its own, and /packages/ has
 * one. A template is created as a draft, so nothing about the live archive
 * changes until the client publishes it; an archive with no published template
 * keeps drawing from the plugin's own templates exactly as before.
 *
 * Nothing here runs unless Elementor Pro is active.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Elementor and Elementor Pro's Theme Builder are available.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_ready() {
	return did_action( 'elementor/loaded' )
		&& class_exists( '\ElementorPro\Plugin' )
		&& class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' );
}

/**
 * Registers the panel category the archive sections are listed under.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function iflynepal_booking_elementor_register_category( $elements_manager ) {
	$elements_manager->add_category(
		IFLYNEPAL_BOOKING_ELEMENTOR_CATEGORY,
		array(
			'title'  => __( 'Packages Archive', 'iflynepal' ),
			'icon'   => 'eicon-folder',
			'active' => true,
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'iflynepal_booking_elementor_register_category' );

/**
 * Registers one widget per archive section.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_elementor_register_widgets( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-archive-section-widget.php';

	foreach ( iflynepal_booking_elementor_archive_sections() as $section ) {
		$widgets_manager->register( new IFly_Nepal_Archive_Section_Widget( array(), array( 'section' => $section ) ) );
	}
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_elementor_register_widgets' );

/**
 * Whether a published Theme Builder template is drawing the archive being viewed.
 *
 * Asked of Elementor Pro's own condition matching, so it also covers templates
 * an administrator made by hand rather than through the admin-bar link.
 *
 * @since 1.0.0
 *
 * @return bool
 */
function iflynepal_booking_elementor_archive_has_template() {
	if ( ! class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
		return false;
	}

	$module = \ElementorPro\Modules\ThemeBuilder\Module::instance();

	if ( ! $module || ! $module->get_conditions_manager() ) {
		return false;
	}

	return (bool) $module->get_conditions_manager()->get_documents_for_location( 'archive' );
}

/**
 * Adds "Edit with Elementor" to the admin bar on the package archives.
 *
 * Only for people who may use Elementor on the archives (editors and administrators,
 * see iflynepal_booking_elementor_capability()), since the first click creates one.
 *
 * @since 1.0.0
 *
 * @param WP_Admin_Bar $admin_bar Admin bar.
 * @return void
 */
function iflynepal_booking_elementor_admin_bar( $admin_bar ) {
	if ( is_admin() || ! iflynepal_booking_elementor_user_can() || ! iflynepal_booking_elementor_ready() ) {
		return;
	}

	$target = iflynepal_booking_elementor_request_target();

	if ( '' === $target ) {
		return;
	}

	/*
	 * When a template already draws this archive, Elementor adds its own
	 * "Edit with Elementor" to the bar and it opens that same template, so a
	 * second link would only repeat it. This one stays for the first click,
	 * the one that creates the template.
	 */
	if ( iflynepal_booking_elementor_archive_has_template() ) {
		return;
	}

	$admin_bar->add_node(
		array(
			'id'    => 'iflynepal-edit-archive-elementor',
			'title' => esc_html__( 'Edit with Elementor', 'iflynepal' ),
			'href'  => wp_nonce_url(
				add_query_arg(
					array(
						'action' => 'iflynepal_edit_archive',
						'target' => $target,
					),
					admin_url( 'admin-post.php' )
				),
				'iflynepal_edit_archive_' . $target
			),
		)
	);
}
add_action( 'admin_bar_menu', 'iflynepal_booking_elementor_admin_bar', 81 );

/**
 * Opens an archive's template in Elementor, creating it first if needed.
 *
 * Runs on a link, so it is guarded three ways: the capability, a nonce tied to
 * this one target, and a strict parse of the target itself. Finding the
 * template first makes the request safe to repeat.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_handle_edit() {
	if ( ! iflynepal_booking_elementor_user_can() ) {
		wp_die( esc_html__( 'You are not allowed to edit this template.', 'iflynepal' ), '', array( 'response' => 403 ) );
	}

	$target = isset( $_GET['target'] ) ? sanitize_text_field( wp_unslash( $_GET['target'] ) ) : '';

	check_admin_referer( 'iflynepal_edit_archive_' . $target );

	if ( ! iflynepal_booking_elementor_ready() ) {
		wp_die( esc_html__( 'Elementor Pro is needed to edit this archive.', 'iflynepal' ), '', array( 'response' => 409 ) );
	}

	$parsed = iflynepal_booking_elementor_parse_target( $target );

	if ( ! $parsed ) {
		wp_die( esc_html__( 'That archive could not be found.', 'iflynepal' ), '', array( 'response' => 404 ) );
	}

	$template_id = iflynepal_booking_elementor_find_template( $target );

	if ( ! $template_id ) {
		$template_id = iflynepal_booking_elementor_create_template( $target, $parsed );
	}

	if ( is_wp_error( $template_id ) ) {
		wp_die( esc_html( $template_id->get_error_message() ), '', array( 'response' => 500 ) );
	}

	$document = \Elementor\Plugin::$instance->documents->get( $template_id );

	if ( ! $document ) {
		wp_die( esc_html__( 'The template could not be opened.', 'iflynepal' ), '', array( 'response' => 500 ) );
	}

	wp_safe_redirect( $document->get_edit_url() );
	exit;
}
add_action( 'admin_post_iflynepal_edit_archive', 'iflynepal_booking_elementor_handle_edit' );

/**
 * Creates an archive's Elementor template: a draft that holds the archive's own
 * sections, tied to the archive by condition and previewing it in the editor.
 *
 * @since 1.0.0
 *
 * @param string                              $target Target string.
 * @param array{kind: string, term: ?WP_Term} $parsed Parsed target.
 * @return int|WP_Error Template ID.
 */
function iflynepal_booking_elementor_create_template( $target, $parsed ) {
	// Two clicks at once must not make two templates.
	$lock = 'iflynepal_archive_lock_' . md5( $target );

	if ( ! add_option( $lock, time(), '', false ) ) {
		if ( (int) get_option( $lock ) < time() - MINUTE_IN_SECONDS ) {
			delete_option( $lock );
		}

		$existing = iflynepal_booking_elementor_find_template( $target );

		return $existing ? $existing : new WP_Error( 'iflynepal_archive_busy', __( 'The template is being created. Try again in a moment.', 'iflynepal' ) );
	}

	$term = 'term' === $parsed['kind'] ? $parsed['term'] : null;

	if ( $term ) {
		/* translators: %s: package type name. */
		$title     = sprintf( __( '%s archive', 'iflynepal' ), $term->name );
		$preview   = array(
			'preview_type' => 'taxonomy/' . IFLYNEPAL_PACKAGE_TAXONOMY,
			'preview_id'   => $term->term_id,
		);
		$condition = array(
			'type'     => 'include',
			'name'     => 'archive',
			'sub_name' => IFLYNEPAL_PACKAGE_TAXONOMY,
			'sub_id'   => (string) $term->term_id,
		);
	} else {
		$title     = __( 'All packages archive', 'iflynepal' );
		$preview   = array( 'preview_type' => 'post_type_archive/' . IFLYNEPAL_PACKAGE_POST_TYPE );
		$condition = array(
			'type'     => 'include',
			'name'     => 'archive',
			'sub_name' => IFLYNEPAL_PACKAGE_POST_TYPE . '_archive',
		);
	}

	$document = \Elementor\Plugin::$instance->documents->create(
		'archive',
		array(
			'post_title'  => $title,
			'post_status' => 'draft',
		),
		array( IFLYNEPAL_BOOKING_ELEMENTOR_TARGET_META => $target )
	);

	if ( is_wp_error( $document ) || ! $document ) {
		delete_option( $lock );

		return is_wp_error( $document ) ? $document : new WP_Error( 'iflynepal_archive_create', __( 'The template could not be created.', 'iflynepal' ) );
	}

	$document->save(
		array(
			'elements' => iflynepal_booking_elementor_layout( $target, iflynepal_booking_elementor_target_slugs( $parsed ) ),
			'settings' => $preview,
		)
	);

	$template_id = $document->get_main_id();

	\ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager()->save_conditions( $template_id, array( $condition ) );

	delete_option( $lock );

	return $template_id;
}

/**
 * The template's starting layout: one full-width container per section, each
 * holding that section's widget, in the order the archive prints them.
 *
 * Falls back to a section and column where Elementor's containers are off.
 *
 * @since 1.0.0
 *
 * @param string   $target Target string, so element IDs differ between templates.
 * @param string[] $slugs  Section slugs, in print order.
 * @return array[] Elementor elements.
 */
function iflynepal_booking_elementor_layout( $target, $slugs ) {
	$sections       = iflynepal_booking_elementor_archive_sections();
	$use_containers = \Elementor\Plugin::$instance->experiments->is_feature_active( 'container' );
	$zero_spacing   = array(
		'unit'     => 'px',
		'top'      => '0',
		'right'    => '0',
		'bottom'   => '0',
		'left'     => '0',
		'isLinked' => true,
	);
	$layout         = array();

	foreach ( $slugs as $slug ) {
		$name = 'iflynepal-archive-' . $slug;

		if ( ! isset( $sections[ $name ] ) ) {
			continue;
		}

		$label  = $sections[ $name ]['label'];
		$widget = array(
			'id'         => substr( md5( $target . $slug . 'widget' ), 0, 7 ),
			'elType'     => 'widget',
			'widgetType' => $name,
			'settings'   => array(),
			'elements'   => array(),
		);

		if ( $use_containers ) {
			$layout[] = array(
				'id'       => substr( md5( $target . $slug ), 0, 7 ),
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(
					'_title'        => $label,
					'content_width' => 'full',
					'padding'       => $zero_spacing,
				),
				'elements' => array( $widget ),
			);
			continue;
		}

		$layout[] = array(
			'id'       => substr( md5( $target . $slug ), 0, 7 ),
			'elType'   => 'section',
			'isInner'  => false,
			'settings' => array(
				'_title' => $label,
				'layout' => 'full_width',
				'gap'    => 'no',
			),
			'elements' => array(
				array(
					'id'       => substr( md5( $target . $slug . 'column' ), 0, 7 ),
					'elType'   => 'column',
					'isInner'  => false,
					'settings' => array( '_column_size' => 100 ),
					'elements' => array( $widget ),
				),
			),
		);
	}

	return $layout;
}

/**
 * Opens the page's <main> landmark around an Elementor-built package archive.
 *
 * The plugin's own templates wrap the archive in <main id="main">; Elementor's
 * archive output has no such element, so without this the page would lose its
 * main landmark. Only the package archives are touched.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_open_main() {
	if ( '' !== iflynepal_booking_elementor_request_target() ) {
		echo '<main id="main">';
	}
}
add_action( 'elementor/theme/before_do_archive', 'iflynepal_booking_elementor_open_main' );

/**
 * Closes the <main> landmark opened by iflynepal_booking_elementor_open_main().
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_close_main() {
	if ( '' !== iflynepal_booking_elementor_request_target() ) {
		echo '</main>';
	}
}
add_action( 'elementor/theme/after_do_archive', 'iflynepal_booking_elementor_close_main' );

/**
 * Keeps an archive's template to the people who may use Elementor on it.
 *
 * Creating one needs iflynepal_booking_elementor_capability() (see iflynepal_booking_elementor_handle_edit()),
 * but Elementor itself lets anyone who can edit posts open a template in its
 * editor once it exists, and the template is a public archive. So editing or
 * deleting one of these templates needs the same capability as creating it, which keeps authors and contributors out.
 * Pages are not touched.
 *
 * @since 1.0.0
 *
 * @param string[] $caps    Primitive capabilities required.
 * @param string   $cap     Capability being checked.
 * @param int      $user_id User ID.
 * @param array    $args    Context; the first item is the post ID for post capabilities.
 * @return string[]
 */
function iflynepal_booking_elementor_restrict_template_caps( $caps, $cap, $user_id, $args ) {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}

	if ( '' === iflynepal_booking_elementor_template_target( $args[0] ) ) {
		return $caps;
	}

	if ( ! user_can( $user_id, iflynepal_booking_elementor_capability() ) ) {
		$caps[] = 'do_not_allow';
	}

	return $caps;
}
add_filter( 'map_meta_cap', 'iflynepal_booking_elementor_restrict_template_caps', 10, 4 );

/**
 * Shows the sections in the Elementor editor.
 *
 * The catalogue stylesheet starts the sections hidden (opacity 0) for their
 * scroll-in entrance, and the script that reveals them is loaded only on the
 * live archive. The editor loads the stylesheet but not that script, so without
 * this every section would sit there invisible.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_elementor_preview_visible() {
	if ( ! iflynepal_booking_elementor_is_template_preview() ) {
		return;
	}

	wp_add_inline_style(
		'iflynepal-catalogue',
		'[data-iflynepal-fade],[data-iflynepal-anim]{opacity:1!important;transform:none!important;transition:none!important}'
	);
}
add_action( 'wp_enqueue_scripts', 'iflynepal_booking_elementor_preview_visible', 21 );

/**
 * Prints the plugin's stylesheets after Elementor's.
 *
 * Elementor ships a reset for every image inside its layouts (`.elementor img`:
 * height auto, no radius, no shadow) with the same weight as the catalogue's
 * own image rules, so whichever sheet prints last wins. Elementor's printed
 * last, and the archive's cards and covers lost their height and corners.
 * Moving the `iflynepal-` stylesheets (the plugin's, and the theme's, which
 * the archive sections also use) after Elementor's gives them the last word
 * again, and only where Elementor's stylesheet is on the page at all.
 *
 * @since 1.0.0
 *
 * @param string[] $handles Style handles in the order they will print.
 * @return string[]
 */
function iflynepal_booking_elementor_style_order( $handles ) {
	if ( ! in_array( 'elementor-frontend', $handles, true ) || ! iflynepal_booking_elementor_is_our_request() ) {
		return $handles;
	}

	$styles = wp_styles();
	$ours   = array();
	$rest   = array();
	$last   = -1;

	foreach ( $handles as $handle ) {
		if ( 0 === strpos( $handle, 'iflynepal-' ) ) {
			$ours[] = $handle;
			continue;
		}

		$rest[] = $handle;
		$src    = isset( $styles->registered[ $handle ] ) ? (string) $styles->registered[ $handle ]->src : '';

		if ( false !== strpos( $src, '/elementor' ) ) {
			$last = count( $rest ) - 1;
		}
	}

	array_splice( $rest, $last + 1, 0, $ours );

	return $rest;
}
add_filter( 'print_styles_array', 'iflynepal_booking_elementor_style_order', 20 );
