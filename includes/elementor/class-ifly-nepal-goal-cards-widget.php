<?php
/**
 * Goal Cards widget.
 *
 * A grid of cards that starts from what a visitor needs ("I sleep badly")
 * rather than from the name of a product. Each card has an icon, the need, a
 * line of text and up to four links. Cards are plain list items, the need is a
 * real heading (tag chosen by the editor) and every link is a real anchor.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Number of link slots on each card.
 */
const IFLYNEPAL_BOOKING_GOAL_CARDS_LINKS = 4;

/**
 * Elementor widget: goal cards.
 */
class IFly_Nepal_Goal_Cards_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-goal-cards';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Goal Cards', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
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
		return array( 'iflynepal', 'goal', 'goals', 'need', 'cards', 'chooser', 'icon', 'links' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_GOAL_CARDS_STYLE );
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
	 * Heading tags an editor may choose for the section heading.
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
	 * Tags an editor may choose for each card's need.
	 *
	 * @return array<string,string>
	 */
	private function title_tags() {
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
				'placeholder' => __( 'Retreats by Goal', 'iflynepal' ),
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

		/* ---------------------------------------------------------------- Cards. */
		$this->start_controls_section( 'section_cards', array( 'label' => __( 'Cards', 'iflynepal' ) ) );

		$this->add_control(
			'cards_help',
			array(
				'type'            => $controls::RAW_HTML,
				'raw'             => esc_html__( 'Each item is one card. Open it to pick an icon, type the need, a line of text and up to four links. A link with no text or no address is skipped. Click "Add card" for the next one.', 'iflynepal' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$cards = new \Elementor\Repeater();

		$cards->add_control(
			'icon',
			array(
				'label'   => __( 'Icon', 'iflynepal' ),
				'type'    => $controls::ICONS,
				'default' => array(
					'value'   => '',
					'library' => 'fa-solid',
				),
			)
		);

		$cards->add_control(
			'title',
			array(
				'label'       => __( 'Need', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'I sleep badly', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'text',
			array(
				'label'       => __( 'Text', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'placeholder' => __( 'Evening routine and calming oil therapies.', 'iflynepal' ),
			)
		);

		for ( $i = 1; $i <= IFLYNEPAL_BOOKING_GOAL_CARDS_LINKS; $i++ ) {
			$cards->add_control(
				'link_' . $i . '_label',
				array(
					/* translators: %d: link number. */
					'label'       => sprintf( __( 'Link %d text', 'iflynepal' ), $i ),
					'type'        => $controls::TEXT,
					'label_block' => true,
					'separator'   => 1 === $i ? 'before' : 'default',
				)
			);

			$cards->add_control(
				'link_' . $i . '_url',
				array(
					/* translators: %d: link number. */
					'label'       => sprintf( __( 'Link %d address', 'iflynepal' ), $i ),
					'type'        => $controls::URL,
					'label_block' => true,
					'options'     => array( 'url', 'is_external', 'nofollow' ),
				)
			);
		}

		$this->add_control(
			'cards',
			array(
				'label'         => __( 'Cards', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $cards->get_controls(),
				'default'       => array( array( 'title' => '' ) ),
				'title_field'   => '{{ title || "Card (empty)" }}',
				'prevent_empty' => false,
				'button_text'   => __( 'Add card', 'iflynepal' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'       => __( 'Tag of each need', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => $this->title_tags(),
				'default'     => 'h3',
				'separator'   => 'before',
				'description' => __( 'Use H3 under an H2 heading. Pick p if the needs should not be headings.', 'iflynepal' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => __( 'Columns', 'iflynepal' ),
				'type'           => $controls::SELECT,
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'selectors'      => array( '{{WRAPPER}} .ifn-goals' => '--ifn-goal-columns: {{VALUE}};' ),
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
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-goals__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-goals__intro' ),
			'title'   => array( __( 'Need', 'iflynepal' ), '.ifn-goals__title' ),
			'text'    => array( __( 'Text', 'iflynepal' ), '.ifn-goals__text' ),
			'link'    => array( __( 'Links', 'iflynepal' ), '.ifn-goals__link' ),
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

			if ( 'link' === $key ) {
				$this->add_control(
					'link_hover_color',
					array(
						'label'     => __( 'Hover colour', 'iflynepal' ),
						'type'      => $controls::COLOR,
						'selectors' => array(
							'{{WRAPPER}} .ifn-goals__link:hover, {{WRAPPER}} .ifn-goals__link:focus-visible' => 'color: {{VALUE}};',
						),
					)
				);
			}

			$this->end_controls_section();
		}

		$this->start_controls_section(
			'style_icon',
			array(
				'label' => __( 'Icon', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => __( 'Colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-goals__icon' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => __( 'Size', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 14,
						'max' => 80,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-goals__icon' => 'font-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_grid',
			array(
				'label' => __( 'Cards', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => __( 'Card padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifn-goals__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card background colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .ifn-goals__grid' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'Line colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-goals' => '--ifn-goal-line: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'grid_radius',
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
				'selectors'  => array( '{{WRAPPER}} .ifn-goals__grid' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Prints the cards.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();

		$cards = array();

		foreach ( isset( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array() as $card ) {
			$links = array();

			for ( $i = 1; $i <= IFLYNEPAL_BOOKING_GOAL_CARDS_LINKS; $i++ ) {
				$label = isset( $card[ 'link_' . $i . '_label' ] ) ? trim( (string) $card[ 'link_' . $i . '_label' ] ) : '';
				$url   = isset( $card[ 'link_' . $i . '_url' ] ) && is_array( $card[ 'link_' . $i . '_url' ] ) ? $card[ 'link_' . $i . '_url' ] : array();

				// A link whose address does not survive cleaning (for example a script address) is skipped.
				if ( '' === $label || empty( $url['url'] ) || '' === esc_url_raw( (string) $url['url'] ) ) {
					continue;
				}

				$links[] = array(
					'label' => $label,
					'url'   => $url,
				);
			}

			$title = isset( $card['title'] ) ? trim( (string) $card['title'] ) : '';
			$text  = isset( $card['text'] ) ? trim( (string) $card['text'] ) : '';

			if ( '' === $title && '' === $text && ! $links ) {
				continue;
			}

			$cards[] = array(
				'id'    => isset( $card['_id'] ) ? (string) $card['_id'] : (string) count( $cards ),
				'icon'  => isset( $card['icon'] ) && is_array( $card['icon'] ) ? $card['icon'] : array(),
				'title' => $title,
				'text'  => $text,
				'links' => $links,
			);
		}

		if ( ! $cards ) {
			if ( $editing ) {
				echo '<div class="ifn-goals"><p class="ifn-goals-note">' . esc_html__( 'Goal Cards: open Cards, add a card, then type the need, a line of text and its links.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$title_tag   = isset( $settings['title_tag'], $this->title_tags()[ $settings['title_tag'] ] ) ? $settings['title_tag'] : 'h3';
		$position    = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';
		$heading     = trim( (string) $settings['heading'] );
		$intro       = trim( (string) $settings['intro'] );

		echo '<div class="ifn-goals">';

		if ( '' !== $heading || '' !== $intro ) {
			printf( '<div class="ifn-goals__head ifn-goals__head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-goals__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-goals__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		echo '<ul class="ifn-goals__grid">';

		foreach ( $cards as $card ) {
			echo '<li class="ifn-goals__card">';

			if ( ! empty( $card['icon']['value'] ) ) {
				echo '<span class="ifn-goals__icon" aria-hidden="true">';
				\Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) );
				echo '</span>';
			}

			if ( '' !== $card['title'] ) {
				printf( '<%1$s class="ifn-goals__title">%2$s</%1$s>', esc_attr( $title_tag ), esc_html( $card['title'] ) );
			}

			if ( '' !== $card['text'] ) {
				echo '<p class="ifn-goals__text">' . esc_html( $card['text'] ) . '</p>';
			}

			if ( $card['links'] ) {
				echo '<div class="ifn-goals__links">';

				foreach ( $card['links'] as $index => $link ) {
					$key = 'goal_' . $card['id'] . '_' . $index;

					$this->add_render_attribute( $key, 'class', 'ifn-goals__link' );
					$this->add_link_attributes( $key, $link['url'] );

					printf(
						'<a %1$s>%2$s</a>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attributes are escaped by Elementor.
						$this->get_render_attribute_string( $key ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						esc_html( $link['label'] )
					);
				}

				echo '</div>';
			}

			echo '</li>';
		}

		echo '</ul></div>';
	}
}
