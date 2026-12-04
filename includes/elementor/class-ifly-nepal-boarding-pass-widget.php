<?php
/**
 * Boarding Pass Cards widget.
 *
 * Each card is one ticket: a label and badge on top, the two airport codes
 * with a plane on a dashed route line, the two city names, a title, three
 * short facts, and a stub with a photo, the fare and a barcode. The card links
 * through its title (the link is stretched over the whole card), so the title
 * stays a real heading with a real link inside it.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: boarding-pass cards.
 */
class IFly_Nepal_Boarding_Pass_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-boarding-pass';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Boarding Pass Cards', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-price-list';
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
		return array( 'iflynepal', 'ticket', 'boarding', 'pass', 'flight', 'tour', 'day tour', 'cards' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_BOARDING_PASS_STYLE );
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
	 * @param int $from Lowest level offered (1 for H1).
	 * @return array<string,string>
	 */
	private function tags( $from = 1 ) {
		$tags = array();

		for ( $level = $from; $level <= 6; $level++ ) {
			$tags[ 'h' . $level ] = 'H' . $level;
		}

		return $tags;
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
				'placeholder' => __( 'Day Tours by Flight', 'iflynepal' ),
				'description' => __( 'Left empty, no heading is printed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => __( 'Heading tag', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->tags(),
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

		/* ------------------------------------------------------------- Cards. */
		$this->start_controls_section( 'section_cards', array( 'label' => __( 'Cards', 'iflynepal' ) ) );

		$this->add_control(
			'cards_help',
			array(
				'type'            => $controls::RAW_HTML,
				'raw'             => esc_html__( 'Each item below is one ticket. Open it and fill in the airport codes, cities, title, the three facts, the photo and the fare. Click "Add card" for the next ticket.', 'iflynepal' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$card = new \Elementor\Repeater();

		$card->add_control(
			'label',
			array(
				'label'       => __( 'Top label', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'default'     => __( 'iFlyNepal · Day tour', 'iflynepal' ),
			)
		);

		$card->add_control(
			'badge',
			array(
				'label'       => __( 'Top badge', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'default'     => __( 'Return same day', 'iflynepal' ),
			)
		);

		$card->add_control(
			'from_code',
			array(
				'label'       => __( 'From: airport code', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'placeholder' => 'KTM',
				'separator'   => 'before',
			)
		);

		$card->add_control(
			'from_city',
			array(
				'label'       => __( 'From: city', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Kathmandu', 'iflynepal' ),
			)
		);

		$card->add_control(
			'to_code',
			array(
				'label'       => __( 'To: airport code', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'placeholder' => 'PKR',
			)
		);

		$card->add_control(
			'to_city',
			array(
				'label'       => __( 'To: city', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Pokhara', 'iflynepal' ),
			)
		);

		$card->add_control(
			'title',
			array(
				'label'       => __( 'Title', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Pokhara Day Tour from Kathmandu by Flight', 'iflynepal' ),
				'separator'   => 'before',
			)
		);

		$card->add_control(
			'link',
			array(
				'label'       => __( 'Link (optional)', 'iflynepal' ),
				'type'        => $controls::URL,
				'label_block' => true,
				'description' => __( 'Makes the title a link that covers the whole card.', 'iflynepal' ),
			)
		);

		$card->add_control(
			'value_1',
			array(
				'label'       => __( 'Fact 1 value', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'About 25 min', 'iflynepal' ),
				'separator'   => 'before',
			)
		);

		$card->add_control(
			'value_2',
			array(
				'label'       => __( 'Fact 2 value', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Private', 'iflynepal' ),
			)
		);

		$card->add_control(
			'value_3',
			array(
				'label'       => __( 'Fact 3 value', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Phewa Lake', 'iflynepal' ),
			)
		);

		$card->add_control(
			'image',
			array(
				'label'       => __( 'Photo', 'iflynepal' ),
				'type'        => $controls::MEDIA,
				'separator'   => 'before',
				'description' => __( 'Shown on the stub, cropped to fit. Its alt text is used for the picture.', 'iflynepal' ),
			)
		);

		$card->add_control(
			'fare',
			array(
				'label'       => __( 'Fare', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'USD 800', 'iflynepal' ),
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'         => __( 'Cards', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $card->get_controls(),
				'default'       => array( array( 'title' => '' ) ),
				'title_field'   => '{{ title || ( from_code && to_code ? from_code + " to " + to_code : "Card (empty)" ) }}',
				'prevent_empty' => false,
				'button_text'   => __( 'Add card', 'iflynepal' ),
			)
		);

		$this->end_controls_section();

		/* ------------------------------------------------------------- Layout. */
		$this->start_controls_section( 'section_layout', array( 'label' => __( 'Layout and labels', 'iflynepal' ) ) );

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Cards per row', 'iflynepal' ),
				'type'           => $controls::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
				),
				'default'        => '2',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'selectors'      => array( '{{WRAPPER}} .ifn-pass-list' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'Card title tag', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->tags( 2 ),
				'default' => 'h3',
			)
		);

		$this->add_control(
			'label_1',
			array(
				'label'       => __( 'Fact 1 label', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'default'     => __( 'Flight', 'iflynepal' ),
				'separator'   => 'before',
				'description' => __( 'The three fact labels are the same on every card. A fact with no value on a card is left out.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_2',
			array(
				'label'   => __( 'Fact 2 label', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Guide', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_3',
			array(
				'label'   => __( 'Fact 3 label', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Highlight', 'iflynepal' ),
			)
		);

		$this->add_control(
			'fare_label',
			array(
				'label'   => __( 'Fare label', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Fare per person', 'iflynepal' ),
			)
		);

		$this->add_control(
			'show_barcode',
			array(
				'label'        => __( 'Show the barcode', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-pass-head__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-pass-head__intro' ),
			'label'   => array( __( 'Top label', 'iflynepal' ), '.ifn-pass__label' ),
			'badge'   => array( __( 'Top badge', 'iflynepal' ), '.ifn-pass__badge' ),
			'code'    => array( __( 'Airport codes', 'iflynepal' ), '.ifn-pass__code' ),
			'city'    => array( __( 'Cities', 'iflynepal' ), '.ifn-pass__city' ),
			'title'   => array( __( 'Card title', 'iflynepal' ), '.ifn-pass__title, {{WRAPPER}} .ifn-pass__title a' ),
			'flabel'  => array( __( 'Fact labels', 'iflynepal' ), '.ifn-pass__fact small' ),
			'fvalue'  => array( __( 'Fact values', 'iflynepal' ), '.ifn-pass__fact b' ),
			'farel'   => array( __( 'Fare label', 'iflynepal' ), '.ifn-pass__fare small' ),
			'fare'    => array( __( 'Fare', 'iflynepal' ), '.ifn-pass__fare b' ),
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
				'label' => __( 'Card', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card background', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-pass__card' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'card_border',
			array(
				'label'     => __( 'Card border colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-pass-list' => '--ifn-pass-line: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'notch_color',
			array(
				'label'       => __( 'Notch colour', 'iflynepal' ),
				'type'        => $controls::COLOR,
				'selectors'   => array( '{{WRAPPER}} .ifn-pass-list' => '--ifn-pass-notch: {{VALUE}};' ),
				'description' => __( 'The two half-circles on the tear line look cut out when they match the section background.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'plane_color',
			array(
				'label'     => __( 'Plane colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-pass-list' => '--ifn-pass-plane: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'barcode_color',
			array(
				'label'     => __( 'Barcode colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-pass-list' => '--ifn-pass-barcode: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'card_radius',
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
				'selectors'  => array( '{{WRAPPER}} .ifn-pass__card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => __( 'Padding of the main side', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .ifn-pass__main' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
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
				'selectors'  => array( '{{WRAPPER}} .ifn-pass-list' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * The plane drawn on the route line.
	 *
	 * @return string SVG markup.
	 */
	private function plane_svg() {
		return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5z" transform="rotate(90 12 12)"/></svg>';
	}

	/**
	 * Prints the cards.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$cards    = array();

		foreach ( isset( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array() as $card ) {
			$text = array();

			foreach ( array( 'label', 'badge', 'from_code', 'from_city', 'to_code', 'to_city', 'title', 'value_1', 'value_2', 'value_3', 'fare' ) as $key ) {
				$text[ $key ] = isset( $card[ $key ] ) ? trim( (string) $card[ $key ] ) : '';
			}

			// A card needs at least a title or the two codes to be worth printing.
			if ( '' === $text['title'] && ( '' === $text['from_code'] || '' === $text['to_code'] ) ) {
				continue;
			}

			$text['image_id'] = isset( $card['image']['id'] ) ? absint( $card['image']['id'] ) : 0;
			$text['link']     = isset( $card['link'] ) && is_array( $card['link'] ) ? $card['link'] : array();
			$cards[]          = $text;
		}

		if ( ! $cards ) {
			if ( $editing ) {
				echo '<div class="ifn-pass-wrap"><p class="ifn-pass-note">' . esc_html__( 'Boarding Pass Cards: open Cards, fill in a card (codes, title, facts, photo, fare) or add another.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$title_tag   = isset( $settings['title_tag'], $this->tags( 2 )[ $settings['title_tag'] ] ) ? $settings['title_tag'] : 'h3';
		$position    = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';
		$heading     = trim( (string) $settings['heading'] );
		$intro       = trim( (string) $settings['intro'] );
		$labels      = array(
			trim( (string) $settings['label_1'] ),
			trim( (string) $settings['label_2'] ),
			trim( (string) $settings['label_3'] ),
		);
		$fare_label  = trim( (string) $settings['fare_label'] );
		$barcode     = ! isset( $settings['show_barcode'] ) || 'yes' === $settings['show_barcode'];

		echo '<div class="ifn-pass-wrap">';

		if ( '' !== $heading || '' !== $intro ) {
			printf( '<div class="ifn-pass-head ifn-pass-head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-pass-head__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-pass-head__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		echo '<ul class="ifn-pass-list">';

		foreach ( $cards as $card ) {
			$this->render_card( $card, $title_tag, $labels, $fare_label, $barcode );
		}

		echo '</ul></div>';
	}

	/**
	 * Prints one ticket.
	 *
	 * @param array    $card       The card's text, photo id and link.
	 * @param string   $title_tag  Heading tag for the card title.
	 * @param string[] $labels     The three fact labels.
	 * @param string   $fare_label The fare label.
	 * @param bool     $barcode    Whether to draw the barcode.
	 * @return void
	 */
	private function render_card( $card, $title_tag, $labels, $fare_label, $barcode ) {
		$title = $card['title'];
		$url   = isset( $card['link']['url'] ) ? esc_url( (string) $card['link']['url'] ) : '';

		echo '<li class="ifn-pass"><div class="ifn-pass__card"><div class="ifn-pass__main">';

		if ( '' !== $card['label'] || '' !== $card['badge'] ) {
			echo '<div class="ifn-pass__top">';
			echo '<span class="ifn-pass__label">' . esc_html( $card['label'] ) . '</span>';
			echo '<b class="ifn-pass__badge">' . esc_html( $card['badge'] ) . '</b>';
			echo '</div>';
		}

		if ( '' !== $card['from_code'] || '' !== $card['to_code'] ) {
			echo '<div class="ifn-pass__codes">';
			echo '<strong class="ifn-pass__code">' . esc_html( $card['from_code'] ) . '</strong>';
			echo '<span class="ifn-pass__line">' . $this->plane_svg() . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
			echo '<strong class="ifn-pass__code">' . esc_html( $card['to_code'] ) . '</strong>';
			echo '</div>';
		}

		if ( '' !== $card['from_city'] || '' !== $card['to_city'] ) {
			echo '<div class="ifn-pass__cities"><span class="ifn-pass__city">' . esc_html( $card['from_city'] ) . '</span><span class="ifn-pass__city">' . esc_html( $card['to_city'] ) . '</span></div>';
		}

		if ( '' !== $title ) {
			$inner = esc_html( $title );

			if ( '' !== $url ) {
				$external = ! empty( $card['link']['is_external'] );
				$rel      = array();

				if ( $external ) {
					$rel[] = 'noopener';
				}

				if ( ! empty( $card['link']['nofollow'] ) ) {
					$rel[] = 'nofollow';
				}

				$inner = sprintf(
					'<a href="%1$s"%2$s%3$s>%4$s</a>',
					esc_url( $url ),
					$external ? ' target="_blank"' : '',
					$rel ? ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : '',
					$inner
				);
			}

			printf( '<%1$s class="ifn-pass__title">%2$s</%1$s>', esc_attr( $title_tag ), $inner ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}

		$facts = '';

		foreach ( array( 1, 2, 3 ) as $number ) {
			$value = $card[ 'value_' . $number ];

			if ( '' === $value ) {
				continue;
			}

			$facts .= '<div class="ifn-pass__fact">';

			if ( '' !== $labels[ $number - 1 ] ) {
				$facts .= '<small>' . esc_html( $labels[ $number - 1 ] ) . '</small>';
			}

			$facts .= '<b>' . esc_html( $value ) . '</b></div>';
		}

		if ( '' !== $facts ) {
			echo '<div class="ifn-pass__facts">' . $facts . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}

		echo '</div>'; // Main side.

		$image = $card['image_id'] ? wp_get_attachment_image(
			$card['image_id'],
			'medium_large',
			false,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
				'sizes'    => '(max-width: 620px) 100vw, 190px',
				'alt'      => '' !== (string) get_post_meta( $card['image_id'], '_wp_attachment_image_alt', true ) ? (string) get_post_meta( $card['image_id'], '_wp_attachment_image_alt', true ) : $title,
			)
		) : '';

		if ( '' !== $image || '' !== $card['fare'] || $barcode ) {
			echo '<div class="ifn-pass__stub">';

			if ( '' !== $image ) {
				echo '<figure class="ifn-pass__photo">' . $image . '</figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
			}

			if ( '' !== $card['fare'] ) {
				echo '<div class="ifn-pass__fare">';

				if ( '' !== $fare_label ) {
					echo '<small>' . esc_html( $fare_label ) . '</small>';
				}

				echo '<b>' . esc_html( $card['fare'] ) . '</b></div>';
			}

			if ( $barcode ) {
				echo '<div class="ifn-pass__barcode" aria-hidden="true"></div>';
			}

			echo '</div>';
		}

		echo '</div></li>';
	}
}
