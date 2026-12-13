<?php
/**
 * Archive Section widget.
 *
 * One Elementor widget per section of a package archive ("Hero", "Package Grid",
 * "Reasons to come" …), so a removed section is put back by dragging its own
 * tile from the panel, and the client can build around them with any native
 * Elementor widget.
 *
 * A single class serves every section. Each registration passes the section in
 * through Elementor's widget $args, the same way the theme's page section
 * widgets do. The section itself is the plugin's template part, unchanged, so
 * the package grid keeps its filters and its card logic, and the copy keeps
 * coming from the package type's own fields; Elementor only decides where on
 * the page it sits.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget wrapping one package archive template part.
 */
class IFly_Nepal_Archive_Section_Widget extends \Elementor\Widget_Base {

	/**
	 * The section this widget renders, from iflynepal_booking_elementor_archive_sections().
	 *
	 * Kept in a property of its own: Elementor only keeps $args as default args
	 * on the type instance, while every page instance is built with them again,
	 * and get_name() is needed by both before the parent constructor finishes.
	 *
	 * @var array{name: string, slug: string, part: string, label: string, icon: string, scope: string}
	 */
	private $section;

	/**
	 * Builds the widget for one section.
	 *
	 * @param array      $data Element data. Empty for the type instance.
	 * @param array|null $args Must carry 'section', an entry of iflynepal_booking_elementor_archive_sections().
	 * @throws \Exception When the section is missing; Elementor skips the element.
	 */
	public function __construct( $data = array(), $args = null ) {
		if ( empty( $args['section'] ) ) {
			throw new \Exception( 'IFly_Nepal_Archive_Section_Widget needs a section.' );
		}

		$this->section = $args['section'];

		parent::__construct( $data, $args );
	}

	/**
	 * Widget slug, e.g. iflynepal-archive-listing.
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
	 * The archive sections' own panel category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( IFLYNEPAL_BOOKING_ELEMENTOR_CATEGORY );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', 'packages', 'archive', $this->section['label'] );
	}

	/**
	 * Shown in the panel only while editing the template of an archive that may
	 * hold this section: every section on a package type, the hero and the grid
	 * on a category, the hero and the bands on /packages/.
	 *
	 * Hiding only affects the panel: a widget already in a template's layout
	 * still renders.
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		$post_id = (int) \Elementor\Plugin::$instance->editor->get_post_id();
		$parsed  = iflynepal_booking_elementor_parse_target( iflynepal_booking_elementor_template_target( $post_id ) );

		return $parsed && in_array( $this->section['slug'], iflynepal_booking_elementor_target_slugs( $parsed ), true );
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
		$this->start_controls_section(
			'section_content',
			array( 'label' => $this->section['label'] )
		);

		$this->add_control(
			'content_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => $this->get_note(),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		if ( 'listing' === $this->section['slug'] ) {
			$this->add_control(
				'card_style',
				array(
					'label'       => __( 'Card style', 'iflynepal' ),
					'type'        => \Elementor\Controls_Manager::SELECT,
					'options'     => array(
						''           => __( 'Standard', 'iflynepal' ),
						'expedition' => __( 'Expedition (wide, with effort meter)', 'iflynepal' ),
					),
					'default'     => '',
					'separator'   => 'before',
					'description' => __( 'Expedition cards show length, region and the package\'s Physical effort.', 'iflynepal' ),
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * The note: where this section's text and images are edited.
	 *
	 * @return string HTML, escaped.
	 */
	private function get_note() {
		$post_id = (int) \Elementor\Plugin::$instance->editor->get_post_id();
		$parsed  = iflynepal_booking_elementor_parse_target( iflynepal_booking_elementor_template_target( $post_id ) );

		if ( 'all-hero' === $this->section['slug'] ) {
			$url   = add_query_arg( 'autofocus[section]', 'iflynepal_packages', admin_url( 'customize.php' ) );
			$where = __( 'Appearance › Customize › Packages Archive', 'iflynepal' );
		} elseif ( 'all-bands' === $this->section['slug'] ) {
			$url   = admin_url( 'edit.php?post_type=' . IFLYNEPAL_PACKAGE_POST_TYPE );
			$where = __( 'Packages', 'iflynepal' );
		} elseif ( $parsed && 'term' === $parsed['kind'] ) {
			$url   = get_edit_term_link( $parsed['term']->term_id, IFLYNEPAL_PACKAGE_TAXONOMY );
			$where = __( 'the package type\'s edit screen', 'iflynepal' );
		} else {
			$url   = admin_url( 'edit-tags.php?taxonomy=' . IFLYNEPAL_PACKAGE_TAXONOMY . '&post_type=' . IFLYNEPAL_PACKAGE_POST_TYPE );
			$where = __( 'Packages › Package Types', 'iflynepal' );
		}

		return sprintf(
			/* translators: %s: link to the place the section's content is edited. */
			esc_html__( 'This section\'s text, images and cards are edited in %s. Here you can move, duplicate or remove it. Removed by mistake? Drag it back from the panel.', 'iflynepal' ),
			'<a href="' . esc_url( (string) $url ) . '" target="_blank" rel="noopener">' . esc_html( $where ) . '</a>'
		);
	}

	/**
	 * Prints the section's template part.
	 *
	 * The part comes from the plugin's own list and the package type from the
	 * request, never from stored settings. The wrapper carries the class the
	 * archive styles hang from, which on a plain archive is on <main>.
	 *
	 * @return void
	 */
	protected function render() {
		$section = $this->section;

		if ( 'all' === $section['scope'] ) {
			echo '<div class="iflynepal-archive iflynepal-archive--all">';
			iflynepal_booking_get_part( $section['part'] );
			echo '</div>';

			return;
		}

		$term = iflynepal_booking_elementor_current_term();

		if ( ! $term instanceof WP_Term ) {
			return;
		}

		$args = array( 'term' => $term );

		if ( 'listing' === $section['slug'] && 'expedition' === $this->get_settings_for_display( 'card_style' ) ) {
			$args['card_style'] = 'expedition';
		}

		echo '<div class="iflynepal-archive">';
		iflynepal_booking_get_part( $section['part'], $args );
		echo '</div>';
	}
}
