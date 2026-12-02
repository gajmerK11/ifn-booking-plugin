<?php
/**
 * Package Section widget.
 *
 * One Elementor widget per section of a single package page ("Photo gallery",
 * "Itinerary", "Price and booking" …), so any section can be added, moved,
 * reordered or removed like any native widget.
 *
 * A single class serves every section. Each registration passes the section in
 * through Elementor's widget $args, the same way the theme's page section
 * widgets and the archive section widgets do. The section itself is the
 * plugin's template part, unchanged, so the booking aside, the dates and the
 * rest keep their logic, and the copy keeps coming from the package's own
 * fields; Elementor only decides where on the page it sits.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget wrapping one single-package template part.
 */
class IFly_Nepal_Package_Section_Widget extends \Elementor\Widget_Base {

	/**
	 * The section this widget renders, from iflynepal_booking_elementor_package_sections().
	 *
	 * Kept in a property of its own: Elementor only keeps $args as default args
	 * on the type instance, while every page instance is built with them again,
	 * and get_name() is needed by both before the parent constructor finishes.
	 *
	 * @var array{name: string, slug: string, part: string, label: string, icon: string, place: string}
	 */
	private $section;

	/**
	 * Builds the widget for one section.
	 *
	 * @param array      $data Element data. Empty for the type instance.
	 * @param array|null $args Must carry 'section', an entry of iflynepal_booking_elementor_package_sections().
	 * @throws \Exception When the section is missing; Elementor skips the element.
	 */
	public function __construct( $data = array(), $args = null ) {
		if ( empty( $args['section'] ) ) {
			throw new \Exception( 'IFly_Nepal_Package_Section_Widget needs a section.' );
		}

		$this->section = $args['section'];

		parent::__construct( $data, $args );
	}

	/**
	 * Widget slug, e.g. iflynepal-package-itinerary.
	 *
	 * @return string
	 */
	public function get_name() {
		return $this->section['name'];
	}

	/**
	 * Widget title: the section's name.
	 *
	 * @return string
	 */
	public function get_title() {
		return $this->section['label'];
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return $this->section['icon'];
	}

	/**
	 * The package sections' own panel category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( IFLYNEPAL_BOOKING_ELEMENTOR_PACKAGE_CATEGORY );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', 'package', 'trip', $this->section['label'] );
	}

	/**
	 * Shown in the panel only while editing a package, so a package's sections
	 * can be added back, moved and reordered there but never placed on a page.
	 *
	 * Hiding only affects the panel: a widget already in a layout still renders.
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		$post_id = (int) \Elementor\Plugin::$instance->editor->get_post_id();

		return $post_id && IFLYNEPAL_PACKAGE_POST_TYPE === get_post_type( $post_id );
	}

	/**
	 * Keeps Elementor's wrapper markup minimal; the template part is a full
	 * section on its own.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Only a note pointing to where the content is edited.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$post_id = (int) \Elementor\Plugin::$instance->editor->get_post_id();
		$url     = $post_id ? get_edit_post_link( $post_id, 'raw' ) : admin_url( 'edit.php?post_type=' . IFLYNEPAL_PACKAGE_POST_TYPE );

		$this->start_controls_section(
			'section_content',
			array( 'label' => $this->section['label'] )
		);

		$this->add_control(
			'content_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					/* translators: %s: link to the package's edit screen. */
					esc_html__( 'This section\'s text, images and prices are edited in %s (the Package Details box). Here you can move, duplicate or remove it. Removed by mistake? Drag it back from the panel.', 'iflynepal' ),
					'<a href="' . esc_url( (string) $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'the package\'s edit screen', 'iflynepal' ) . '</a>'
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Prints the section's template part for the package being shown.
	 *
	 * The part comes from the plugin's own list and the package from the
	 * request, never from stored settings.
	 *
	 * @return void
	 */
	protected function render() {
		$post_id = (int) get_the_ID();

		if ( ! $post_id || IFLYNEPAL_PACKAGE_POST_TYPE !== get_post_type( $post_id ) ) {
			return;
		}

		$args = array( 'id' => $post_id );

		if ( 'packing-map' === $this->section['slug'] ) {
			$args['lb_index'] = iflynepal_package_photo_set( $post_id )['map_index'];
		}

		iflynepal_booking_get_part( $this->section['part'], $args );
	}
}
