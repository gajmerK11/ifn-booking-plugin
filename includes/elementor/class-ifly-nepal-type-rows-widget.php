<?php
/**
 * Package Type Rows widget.
 *
 * A list of rows, one per package type the editor picks. Image, name and the
 * archive link come from the package type itself; the count is the number of
 * published packages filed under it; the small line and the description are
 * words typed in the widget. Heading, intro, the two heading tags, the count
 * wording and the look are all settings, so one widget serves retreats, tours,
 * wilderness and any later type.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: rows of package types.
 */
class IFly_Nepal_Type_Rows_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-type-rows';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Package Type Rows', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-post-list';
	}

	/**
	 * Panel group.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( IFLYNEPAL_BOOKING_TYPE_ROWS_CATEGORY );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'iflynepal', 'package', 'type', 'category', 'rows', 'styles', 'list' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_TYPE_ROWS_STYLE );
	}

	/**
	 * Keeps Elementor's wrapper markup minimal.
	 *
	 * @return bool
	 */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	/**
	 * Heading tags an editor may choose.
	 *
	 * @return array<string,string>
	 */
	private function heading_tags() {
		return array(
			'h1' => 'H1',
			'h2' => 'H2',
			'h3' => 'H3',
			'h4' => 'H4',
			'h5' => 'H5',
			'h6' => 'H6',
		);
	}

	/**
	 * Where the intro line sits relative to the heading.
	 *
	 * @return array<string,string>
	 */
	private function intro_positions() {
		return array(
			'below'        => __( 'Below the heading', 'iflynepal' ),
			'above'        => __( 'Above the heading', 'iflynepal' ),
			'right-bottom' => __( 'Right of the heading, bottom aligned', 'iflynepal' ),
			'right-center' => __( 'Right of the heading, centred', 'iflynepal' ),
			'right-top'    => __( 'Right of the heading, top aligned', 'iflynepal' ),
		);
	}

	/**
	 * The label each row shows in the panel: its own title when one is typed,
	 * otherwise the picked package type's name, so a closed row says which type it is.
	 *
	 * Printed with {{ }} (escaped), never {{{ }}}, because type names are data.
	 *
	 * @return string Elementor repeater title template.
	 */
	private function row_label_template() {
		// No braces may appear inside {{ }}: Elementor's template parser stops at the first one. The names come from window.iflynepalTypeNames (see iflynepal_booking_type_rows_editor_names()).
		return '{{ title || ( window.iflynepalTypeNames && window.iflynepalTypeNames[ type ] ) || "Row" }}';
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$controls = \Elementor\Controls_Manager::class;

		/* ------------------------------------------------------------ Heading. */
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'iflynepal' ) ) );

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Heading', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Six Retreat Styles in Nepal', 'iflynepal' ),
				'description' => __( 'Left empty, no heading is printed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => __( 'Heading tag', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->heading_tags(),
				'default' => 'h2',
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'       => __( 'Intro line', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'Left empty, nothing is printed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'intro_position',
			array(
				'label'       => __( 'Intro position', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => $this->intro_positions(),
				'default'     => 'below',
				'description' => __( 'The "right" options sit beside the heading and stack under it on phones.', 'iflynepal' ),
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------- Rows. */
		$this->start_controls_section( 'section_rows', array( 'label' => __( 'Rows', 'iflynepal' ) ) );

		$this->add_control(
			'layout',
			array(
				'label'       => __( 'Layout', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => array(
					'rows'  => __( 'Rows (image left, text, count)', 'iflynepal' ),
					'tiles' => __( 'Tiles (photo with text over it)', 'iflynepal' ),
				),
				'default'     => 'rows',
				'description' => __( 'Tiles show the small line, title, description and count over the photo. The whole tile opens the package type page.', 'iflynepal' ),
			)
		);

		$this->add_responsive_control(
			'tile_columns',
			array(
				'label'          => __( 'Tiles per row', 'iflynepal' ),
				'type'           => $controls::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'default'        => '3',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'condition'      => array( 'layout' => 'tiles' ),
				'selectors'      => array( '{{WRAPPER}} .ifn-type-rows__list--tiles' => '--ifn-tile-columns: {{VALUE}};' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'type',
			array(
				'label'       => __( 'Package type', 'iflynepal' ),
				'type'        => $controls::SELECT2,
				'options'     => iflynepal_booking_type_rows_choices(),
				'label_block' => true,
				'description' => __( 'Image, name and link come from this package type. The count is its published packages.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => __( 'Title (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'description' => __( 'Replaces the package type\'s name in this row.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'       => __( 'Image (optional)', 'iflynepal' ),
				'type'        => $controls::MEDIA,
				'description' => __( 'Replaces the package type\'s hero image in this row. Shown at 4:3.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'meta',
			array(
				'label'       => __( 'Small line', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( '5 to 21 days, Kathmandu', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'       => __( 'Description', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 4,
				'description' => __( 'Plain text. Links, bold, italic and line breaks are kept.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'rows',
			array(
				'label'         => __( 'Rows', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $repeater->get_controls(),
				'title_field'   => $this->row_label_template(),
				'prevent_empty' => false,
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => __( 'Row title tag', 'iflynepal' ),
				'type'      => $controls::SELECT,
				'options'   => array(
					'h2' => 'H2',
					'h3' => 'H3',
				),
				'default'   => 'h3',
				'separator' => 'before',
			)
		);

		$this->add_control(
			'count_one',
			array(
				'label'   => __( 'Count word, one', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'retreat', 'iflynepal' ),
			)
		);

		$this->add_control(
			'count_many',
			array(
				'label'       => __( 'Count word, many', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'default'     => __( 'retreats', 'iflynepal' ),
				'description' => __( 'Shown as "5 retreats". Used for 0 and for 2 or more.', 'iflynepal' ),
			)
		);

		$this->end_controls_section();

		$this->register_style_controls();
	}

	/**
	 * Style tab.
	 *
	 * @return void
	 */
	private function register_style_controls() {
		$controls = \Elementor\Controls_Manager::class;
		$typo     = \Elementor\Group_Control_Typography::get_type();

		$pairs = array(
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-type-rows__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-type-rows__intro' ),
			'title'   => array( __( 'Row title', 'iflynepal' ), '.ifn-type-rows__title' ),
			'meta'    => array( __( 'Small line', 'iflynepal' ), '.ifn-type-rows__meta' ),
			'desc'    => array( __( 'Description', 'iflynepal' ), '.ifn-type-rows__desc' ),
			'count'   => array( __( 'Count link', 'iflynepal' ), '.ifn-type-rows__count a' ),
		);

		foreach ( $pairs as $key => $pair ) {
			$this->start_controls_section(
				'style_' . $key,
				array(
					'label' => $pair[0],
					'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
				)
			);

			$this->add_group_control(
				$typo,
				array(
					'name'     => $key . '_typography',
					'selector' => '{{WRAPPER}} ' . $pair[1],
				)
			);

			$this->add_control(
				$key . '_color',
				array(
					'label'     => __( 'Colour', 'iflynepal' ),
					'type'      => $controls::COLOR,
					'selectors' => array( '{{WRAPPER}} ' . $pair[1] => 'color: {{VALUE}};' ),
				)
			);

			if ( 'title' === $key || 'count' === $key ) {
				$this->add_control(
					$key . '_hover_color',
					array(
						'label'     => __( 'Hover colour', 'iflynepal' ),
						'type'      => $controls::COLOR,
						'selectors' => array(
							'title' === $key
								? '{{WRAPPER}} .ifn-type-rows__row:hover .ifn-type-rows__title'
								: '{{WRAPPER}} .ifn-type-rows__count a:hover' => 'color: {{VALUE}};',
						),
					)
				);
			}

			$this->end_controls_section();
		}

		$this->start_controls_section(
			'style_layout',
			array(
				'label' => __( 'Rows layout', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'row_padding',
			array(
				'label'      => __( 'Row padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'condition'  => array( 'layout' => 'rows' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__row' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'row_gap',
			array(
				'label'      => __( 'Gap between columns', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'condition'  => array( 'layout' => 'rows' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__row' => 'column-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'image_radius',
			array(
				'label'      => __( 'Image corner radius', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'condition'  => array( 'layout' => 'rows' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__image' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'Divider colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'condition' => array( 'layout' => 'rows' ),
				'selectors' => array(
					'{{WRAPPER}} .ifn-type-rows__list, {{WRAPPER}} .ifn-type-rows__row' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_tiles',
			array(
				'label'     => __( 'Tiles layout', 'iflynepal' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'layout' => 'tiles' ),
			)
		);

		$this->add_responsive_control(
			'tile_ratio',
			array(
				'label'          => __( 'Tile shape', 'iflynepal' ),
				'type'           => $controls::SELECT,
				'options'        => array(
					'3 / 4'   => __( 'Tall, 3:4', 'iflynepal' ),
					'4 / 5'   => __( 'Tall, 4:5', 'iflynepal' ),
					'1 / 1'   => __( 'Square', 'iflynepal' ),
					'4 / 3'   => __( 'Wide, 4:3', 'iflynepal' ),
					'16 / 10' => __( 'Wide, 16:10', 'iflynepal' ),
				),
				'default'        => '3 / 4',
				'tablet_default' => '16 / 10',
				'mobile_default' => '16 / 10',
				'selectors'      => array( '{{WRAPPER}} .ifn-type-rows__list--tiles .ifn-type-rows__row' => 'aspect-ratio: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'tile_gap',
			array(
				'label'      => __( 'Gap between tiles', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__list--tiles' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'tile_radius',
			array(
				'label'      => __( 'Corner radius', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__list--tiles .ifn-type-rows__row' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'tile_shade',
			array(
				'label'       => __( 'Shade colour behind the text', 'iflynepal' ),
				'type'        => $controls::COLOR,
				'selectors'   => array( '{{WRAPPER}} .ifn-type-rows__list--tiles' => '--ifn-tile-shade: {{VALUE}};' ),
				'description' => __( 'The shade fades from this colour at the bottom to clear. Use a dark colour so the text stays readable.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'tile_padding',
			array(
				'label'      => __( 'Text padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-type-rows__overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Description markup: plain text with links, bold, italic and breaks.
	 *
	 * @param string $text Typed text.
	 * @return string Safe HTML.
	 */
	private function description_html( $text ) {
		return wp_kses(
			nl2br( $text ),
			array(
				'a'      => array(
					'href'   => true,
					'title'  => true,
					'rel'    => true,
					'target' => true,
				),
				'strong' => array(),
				'em'     => array(),
				'br'     => array(),
			)
		);
	}

	/**
	 * Prints the rows.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$rows     = isset( $settings['rows'] ) && is_array( $settings['rows'] ) ? $settings['rows'] : array();

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$title_tag   = ( isset( $settings['title_tag'] ) && 'h2' === $settings['title_tag'] ) ? 'h2' : 'h3';
		$tiles       = isset( $settings['layout'] ) && 'tiles' === $settings['layout'];
		$count_one   = '' !== (string) $settings['count_one'] ? (string) $settings['count_one'] : __( 'retreat', 'iflynepal' );
		$count_many  = '' !== (string) $settings['count_many'] ? (string) $settings['count_many'] : __( 'retreats', 'iflynepal' );

		$items = array();

		foreach ( $rows as $row ) {
			$term_id = isset( $row['type'] ) ? absint( $row['type'] ) : 0;
			$term    = $term_id ? get_term( $term_id, IFLYNEPAL_PACKAGE_TAXONOMY ) : null;

			if ( ! $term instanceof WP_Term ) {
				// Picked type was deleted, or the row is still empty: the live page skips it, the editor says so.
				if ( $editing ) {
					$items[] = array( 'missing' => true );
				}

				continue;
			}

			$items[] = array(
				'missing' => false,
				'term'    => $term,
				'row'     => $row,
			);
		}

		if ( ! $items ) {
			if ( $editing ) {
				echo '<div class="ifn-type-rows"><p class="ifn-type-rows__note">' . esc_html__( 'Package Type Rows: add a row and pick a package type.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		echo '<div class="ifn-type-rows">';

		$heading = trim( (string) $settings['heading'] );
		$intro   = trim( (string) $settings['intro'] );

		if ( '' !== $heading || '' !== $intro ) {
			$position = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';

			printf( '<div class="ifn-type-rows__head ifn-type-rows__head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-type-rows__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-type-rows__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		printf( '<ul class="ifn-type-rows__list%s">', $tiles ? ' ifn-type-rows__list--tiles' : '' );

		foreach ( $items as $item ) {
			if ( $item['missing'] ) {
				echo '<li class="ifn-type-rows__row ifn-type-rows__row--no-image"><p class="ifn-type-rows__note">' . esc_html__( 'This row\'s package type no longer exists. It is hidden on the live page; pick another or remove the row.', 'iflynepal' ) . '</p></li>';

				continue;
			}

			$this->render_row( $item['term'], $item['row'], $title_tag, $count_one, $count_many, $tiles );
		}

		echo '</ul></div>';
	}

	/**
	 * Prints one row.
	 *
	 * @param WP_Term $term       The package type.
	 * @param array   $row        The repeater row.
	 * @param string  $title_tag  h2 or h3.
	 * @param string  $count_one  Count word for one.
	 * @param string  $count_many Count word for none or many.
	 * @param bool    $tiles      True for the tile layout.
	 * @return void
	 */
	private function render_row( $term, $row, $title_tag, $count_one, $count_many, $tiles = false ) {
		$title = isset( $row['title'] ) ? trim( (string) $row['title'] ) : '';
		$title = '' !== $title ? $title : $term->name;
		$meta  = isset( $row['meta'] ) ? trim( (string) $row['meta'] ) : '';
		$desc  = isset( $row['description'] ) ? trim( (string) $row['description'] ) : '';

		// Replacement image first, then the package type's own hero image.
		$image_id = ( isset( $row['image']['id'] ) ) ? absint( $row['image']['id'] ) : 0;

		if ( ! $image_id ) {
			$image_id = absint( iflynepal_archive_field( $term->term_id, 'hero_image' ) );
		}

		$image = $image_id ? wp_get_attachment_image(
			$image_id,
			$tiles ? 'large' : 'medium_large',
			false,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
				'sizes'    => $tiles ? '(max-width: 980px) 100vw, 480px' : '(max-width: 760px) 130px, 200px',
				'alt'      => (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) !== '' ? (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : $title,
			)
		) : '';

		$count = iflynepal_booking_type_rows_count( $term->term_id );
		$link  = get_term_link( $term );

		printf(
			'<li class="ifn-type-rows__row%1$s%2$s">',
			'' === $image ? ' ifn-type-rows__row--no-image' : '',
			$tiles ? ' ifn-type-rows__row--tile' : ''
		);

		if ( '' !== $image ) {
			echo '<figure class="ifn-type-rows__image">' . $image . '</figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
		}

		if ( $tiles ) {
			echo '<div class="ifn-type-rows__overlay">';
		}

		echo '<div class="ifn-type-rows__body">';
		printf( '<%1$s class="ifn-type-rows__title">%2$s</%1$s>', esc_attr( $title_tag ), esc_html( $title ) );

		if ( '' !== $meta ) {
			echo '<small class="ifn-type-rows__meta">' . esc_html( $meta ) . '</small>';
		}

		echo '</div>';

		echo '<div class="ifn-type-rows__desc">';

		if ( '' !== $desc ) {
			echo '<p>' . $this->description_html( $desc ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
		}

		echo '</div>';

		$label = $count . ' ' . ( 1 === $count ? $count_one : $count_many );

		echo '<span class="ifn-type-rows__count">';

		if ( is_wp_error( $link ) ) {
			echo esc_html( $label );
		} else {
			printf(
				'<a href="%1$s">%2$s &rarr;<span class="ifn-type-rows__sr"> %3$s</span></a>',
				esc_url( $link ),
				esc_html( $label ),
				/* translators: %s: package type name. */
				esc_html( sprintf( __( '– view %s', 'iflynepal' ), $title ) )
			);
		}

		echo '</span>';

		if ( $tiles ) {
			echo '</div>';
		}

		echo '</li>';
	}
}
