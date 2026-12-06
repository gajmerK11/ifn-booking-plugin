<?php
/**
 * Field Notes widget.
 *
 * A grid of paper cards, one per entry: photo, number, place, name, Latin name
 * and a line of text. Numbering is automatic ("No. 01", "No. 02"...) unless a
 * card types its own. The tilt and the tape are switches.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: field notes.
 */
class IFly_Nepal_Field_Notes_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-field-notes';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Field Notes', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-box';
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
		return array( 'iflynepal', 'field', 'notes', 'wildlife', 'animals', 'cards', 'species' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_FIELD_NOTES_STYLE );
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
	 * Tags for each card's name.
	 *
	 * @return array<string,string>
	 */
	private function name_tags() {
		return array(
			'h2' => 'H2',
			'h3' => 'H3',
			'h4' => 'H4',
			'h5' => 'H5',
			'h6' => 'H6',
			'p'  => 'p',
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
				'placeholder' => __( 'Field Notes: Wildlife You May See', 'iflynepal' ),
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
				'label'   => __( 'Intro position', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->intro_positions(),
				'default' => 'below',
			)
		);

		$this->end_controls_section();

		/* ---------------------------------------------------------------- Notes. */
		$this->start_controls_section( 'section_notes', array( 'label' => __( 'Notes', 'iflynepal' ) ) );

		$this->add_control(
			'notes_help',
			array(
				'type'            => $controls::RAW_HTML,
				'raw'             => esc_html__( 'Each item is one paper card. The number is added in order ("No. 01", "No. 02"...) unless you type your own on a card. A card with no name and no photo is skipped.', 'iflynepal' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$notes = new \Elementor\Repeater();

		$notes->add_control(
			'image',
			array(
				'label'       => __( 'Photo', 'iflynepal' ),
				'type'        => $controls::MEDIA,
				'description' => __( 'Shown at 4:3 and cropped to fit, so any picture works.', 'iflynepal' ),
			)
		);

		$notes->add_control(
			'name',
			array(
				'label'       => __( 'Name', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Bengal tiger', 'iflynepal' ),
			)
		);

		$notes->add_control(
			'latin',
			array(
				'label'       => __( 'Latin name (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Panthera tigris tigris', 'iflynepal' ),
			)
		);

		$notes->add_control(
			'place',
			array(
				'label'       => __( 'Place (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Bardiya', 'iflynepal' ),
			)
		);

		$notes->add_control(
			'text',
			array(
				'label'       => __( 'Text', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'description' => __( 'Links, bold, italic and line breaks are kept.', 'iflynepal' ),
			)
		);

		$notes->add_control(
			'number',
			array(
				'label'       => __( 'Number (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'placeholder' => __( 'No. 01', 'iflynepal' ),
				'description' => __( 'Replaces the automatic number on this card.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'notes',
			array(
				'label'         => __( 'Notes', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $notes->get_controls(),
				'default'       => array( array( 'name' => '' ) ),
				'title_field'   => '{{ name || "Note (empty)" }}',
				'prevent_empty' => false,
				'button_text'   => __( 'Add note', 'iflynepal' ),
			)
		);

		$this->add_control(
			'name_tag',
			array(
				'label'     => __( 'Tag of each name', 'iflynepal' ),
				'type'      => $controls::SELECT,
				'options'   => $this->name_tags(),
				'default'   => 'h3',
				'separator' => 'before',
			)
		);

		$this->end_controls_section();

		/* ------------------------------------------------------------ Look. */
		$this->start_controls_section( 'section_look', array( 'label' => __( 'Numbering and look', 'iflynepal' ) ) );

		$this->add_control(
			'number_prefix',
			array(
				'label'       => __( 'Number prefix', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'default'     => __( 'No.', 'iflynepal' ),
				'description' => __( 'Printed before the automatic number, for example "No. 01". Leave empty to print the number only. Numbers are hidden entirely if "Show numbers" is off.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'show_numbers',
			array(
				'label'        => __( 'Show numbers', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'tilt',
			array(
				'label'        => __( 'Tilt the cards', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'flat_mobile',
			array(
				'label'        => __( 'Straighten on phones', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'condition'    => array( 'tilt' => 'yes' ),
			)
		);

		$this->add_control(
			'tape',
			array(
				'label'        => __( 'Tape strip', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Cards per row', 'iflynepal' ),
				'type'           => $controls::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'separator'      => 'before',
				'selectors'      => array( '{{WRAPPER}} .ifn-notes' => '--ifn-notes-columns: {{VALUE}};' ),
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
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-notes__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-notes__intro' ),
			'meta'    => array( __( 'Number and place', 'iflynepal' ), '.ifn-notes__meta' ),
			'name'    => array( __( 'Name', 'iflynepal' ), '.ifn-notes__name' ),
			'latin'   => array( __( 'Latin name', 'iflynepal' ), '.ifn-notes__latin' ),
			'text'    => array( __( 'Text', 'iflynepal' ), '.ifn-notes__text' ),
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

			$this->end_controls_section();
		}

		$this->start_controls_section(
			'style_card',
			array(
				'label' => __( 'Cards', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'paper_color',
			array(
				'label'     => __( 'Paper colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-notes' => '--ifn-notes-paper: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'tape_color',
			array(
				'label'     => __( 'Tape colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-notes' => '--ifn-notes-tape: {{VALUE}};' ),
				'condition' => array( 'tape' => 'yes' ),
			)
		);

		$this->add_control(
			'tilt_angle',
			array(
				'label'      => __( 'Tilt angle', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array(
					'deg' => array(
						'min'  => 0,
						'max'  => 4,
						'step' => 0.1,
					),
				),
				'default'    => array(
					'unit' => 'deg',
					'size' => 1.1,
				),
				'condition'  => array( 'tilt' => 'yes' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-notes' => '--ifn-notes-tilt: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => __( 'Card padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifn-notes__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_gap',
			array(
				'label'      => __( 'Gap between cards', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-notes__list' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Text markup: plain text with links, bold, italic and breaks.
	 *
	 * @param string $text Typed text.
	 * @return string Safe HTML.
	 */
	private function text_html( $text ) {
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
	 * Prints the cards.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$items = array();

		foreach ( isset( $settings['notes'] ) && is_array( $settings['notes'] ) ? $settings['notes'] : array() as $note ) {
			$name     = isset( $note['name'] ) ? trim( (string) $note['name'] ) : '';
			$image_id = isset( $note['image']['id'] ) ? absint( $note['image']['id'] ) : 0;

			if ( '' === $name && ! $image_id ) {
				continue;
			}

			$items[] = array(
				'name'     => $name,
				'image_id' => $image_id,
				'latin'    => isset( $note['latin'] ) ? trim( (string) $note['latin'] ) : '',
				'place'    => isset( $note['place'] ) ? trim( (string) $note['place'] ) : '',
				'text'     => isset( $note['text'] ) ? trim( (string) $note['text'] ) : '',
				'number'   => isset( $note['number'] ) ? trim( (string) $note['number'] ) : '',
			);
		}

		if ( ! $items ) {
			if ( $editing ) {
				echo '<div class="ifn-notes"><p class="ifn-notes-note">' . esc_html__( 'Field Notes: open Notes, add a note, then pick a photo and type the name.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$name_tag    = isset( $settings['name_tag'], $this->name_tags()[ $settings['name_tag'] ] ) ? $settings['name_tag'] : 'h3';
		$position    = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';
		$heading     = trim( (string) $settings['heading'] );
		$intro       = trim( (string) $settings['intro'] );
		$prefix      = trim( (string) $settings['number_prefix'] );
		$numbers     = 'yes' === $settings['show_numbers'];
		$tilt        = 'yes' === $settings['tilt'];

		$classes = array( 'ifn-notes' );

		if ( $tilt ) {
			$classes[] = 'ifn-notes--tilt';

			if ( 'yes' === $settings['flat_mobile'] ) {
				$classes[] = 'ifn-notes--flat-mobile';
			}
		}

		if ( 'yes' === $settings['tape'] ) {
			$classes[] = 'ifn-notes--tape';
		}

		printf( '<div class="%s">', esc_attr( implode( ' ', $classes ) ) );

		if ( '' !== $heading || '' !== $intro ) {
			printf( '<div class="ifn-notes__head ifn-notes__head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-notes__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-notes__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		echo '<ul class="ifn-notes__list">';

		foreach ( $items as $index => $item ) {
			$label = '';

			if ( $numbers ) {
				$label = '' !== $item['number'] ? $item['number'] : trim( $prefix . ' ' . str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) );
			}

			$alt   = $item['image_id'] ? trim( (string) get_post_meta( $item['image_id'], '_wp_attachment_image_alt', true ) ) : '';
			$image = $item['image_id'] ? wp_get_attachment_image(
				$item['image_id'],
				'medium_large',
				false,
				array(
					'loading'  => 'lazy',
					'decoding' => 'async',
					'sizes'    => '(max-width: 620px) 100vw, (max-width: 980px) 50vw, 320px',
					'alt'      => '' !== $alt ? $alt : $item['name'],
				)
			) : '';

			echo '<li class="ifn-notes__card">';

			if ( '' !== $image ) {
				echo '<figure class="ifn-notes__photo">' . $image . '</figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
			}

			if ( '' !== $label || '' !== $item['place'] ) {
				echo '<div class="ifn-notes__meta"><span>' . esc_html( $label ) . '</span><span>' . esc_html( $item['place'] ) . '</span></div>';
			}

			if ( '' !== $item['name'] ) {
				printf( '<%1$s class="ifn-notes__name">%2$s</%1$s>', esc_attr( $name_tag ), esc_html( $item['name'] ) );
			}

			if ( '' !== $item['latin'] ) {
				echo '<em class="ifn-notes__latin">' . esc_html( $item['latin'] ) . '</em>';
			}

			if ( '' !== $item['text'] ) {
				echo '<p class="ifn-notes__text">' . $this->text_html( $item['text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
			}

			echo '</li>';
		}

		echo '</ul></div>';
	}
}
