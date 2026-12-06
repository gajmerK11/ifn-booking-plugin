<?php
/**
 * Adventure Cards widget.
 *
 * Each card picks one published package and shows it as a wide card. Link,
 * photo, title, badge, length, place, price and summary come from the package's
 * own card fields; anything typed on the card replaces them. The effort meter
 * (one to four bars) is picked on the card because packages have no such field.
 * The whole card is one link, held by the title.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: adventure cards.
 */
class IFly_Nepal_Adventure_Cards_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-adventure-cards';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Adventure Cards', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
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
		return array( 'iflynepal', 'adventure', 'package', 'cards', 'trip', 'effort', 'expedition' );
	}

	/**
	 * Stylesheet printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_ADVENTURE_CARDS_STYLE );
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
	 * Tags for each card's title.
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
	 * Effort levels: bars lit => wording.
	 *
	 * @return array<string,string>
	 */
	private function efforts() {
		return array(
			'1' => __( 'Low', 'iflynepal' ),
			'2' => __( 'Low to moderate', 'iflynepal' ),
			'3' => __( 'Moderate', 'iflynepal' ),
			'4' => __( 'High', 'iflynepal' ),
		);
	}

	/**
	 * Photo positions.
	 *
	 * @return array<string,string>
	 */
	private function photo_positions() {
		return array(
			'top'       => __( 'Above the text', 'iflynepal' ),
			'side'      => __( 'Left of the text', 'iflynepal' ),
			'alternate' => __( 'Alternating left and right', 'iflynepal' ),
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
				'placeholder' => __( 'All Wilderness Adventures', 'iflynepal' ),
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
				'raw'             => esc_html__( 'Each item is one card. Pick a package: its link, photo, title, badge, length, place, price and summary are used. Anything you type on the card replaces the package\'s own. The effort meter is set here only.', 'iflynepal' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$cards = new \Elementor\Repeater();

		$cards->add_control(
			'package',
			array(
				'label'       => __( 'Package', 'iflynepal' ),
				'type'        => $controls::SELECT2,
				'options'     => iflynepal_booking_adventure_cards_packages(),
				'label_block' => true,
			)
		);

		$cards->add_control(
			'badge',
			array(
				'label'       => __( 'Badge (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'description' => __( 'Replaces the package\'s card label. For example "Short break".', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'title',
			array(
				'label'       => __( 'Title (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'description' => __( 'Replaces the package title on this card.', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'image',
			array(
				'label'       => __( 'Photo (optional)', 'iflynepal' ),
				'type'        => $controls::MEDIA,
				'description' => __( 'Replaces the package\'s featured image on this card.', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'text',
			array(
				'label'       => __( 'Text (optional)', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 4,
				'description' => __( 'Replaces the package\'s hover summary. Left empty and the package has none, no text is shown. Links, bold, italic and line breaks are kept.', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'length',
			array(
				'label'       => __( 'Length (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( '2 days', 'iflynepal' ),
				'description' => __( 'Replaces the package\'s duration.', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'region',
			array(
				'label'       => __( 'Region (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Bardiya', 'iflynepal' ),
				'description' => __( 'Replaces the package\'s "place or suitability".', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'effort',
			array(
				'label'       => __( 'Effort', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => array( '' => __( 'Not shown', 'iflynepal' ) ) + $this->efforts(),
				'default'     => '',
				'description' => __( 'Lights one to four bars and prints the wording under "Effort".', 'iflynepal' ),
			)
		);

		$cards->add_control(
			'price',
			array(
				'label'       => __( 'Price (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'USD 1,400', 'iflynepal' ),
				'description' => __( 'Replaces the package\'s price. Shown as typed.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'         => __( 'Cards', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $cards->get_controls(),
				// No braces inside {{ }}: the names come from window.iflynepalPackageNames.
				'title_field'   => '{{ title || ( window.iflynepalPackageNames && window.iflynepalPackageNames[ package ] ) || "Card" }}',
				'prevent_empty' => false,
				'button_text'   => __( 'Add card', 'iflynepal' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'     => __( 'Tag of each card title', 'iflynepal' ),
				'type'      => $controls::SELECT,
				'options'   => $this->title_tags(),
				'default'   => 'h3',
				'separator' => 'before',
			)
		);

		$this->end_controls_section();

		/* ------------------------------------------------------------- Wording. */
		$this->start_controls_section( 'section_wording', array( 'label' => __( 'Labels and layout', 'iflynepal' ) ) );

		$this->add_control(
			'label_length',
			array(
				'label'   => __( 'Label: length', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Length', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_region',
			array(
				'label'   => __( 'Label: region', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Region', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_effort',
			array(
				'label'   => __( 'Label: effort', 'iflynepal' ),
				'type'    => $controls::TEXT,
				'default' => __( 'Effort', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_price',
			array(
				'label'       => __( 'Label before the price', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'placeholder' => __( 'From', 'iflynepal' ),
				'description' => __( 'A small word before the price. Leave empty when the package price already says "From", as most do.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'label_button',
			array(
				'label'       => __( 'Button wording', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'default'     => __( 'View trip', 'iflynepal' ),
				'description' => __( 'The whole card is the link; the button is its visible prompt. Leave empty to hide it.', 'iflynepal' ),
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
				),
				'default'        => '2',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'separator'      => 'before',
				'selectors'      => array( '{{WRAPPER}} .ifn-adv' => '--ifn-adv-columns: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'photo_position',
			array(
				'label'       => __( 'Photo position', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => $this->photo_positions(),
				'default'     => 'top',
				'description' => __( 'Left and alternating suit one card per row. On tablets and phones the photo is always above the text.', 'iflynepal' ),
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
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-adv__heading' ),
			'intro'   => array( __( 'Intro', 'iflynepal' ), '.ifn-adv__intro' ),
			'badge'   => array( __( 'Badge', 'iflynepal' ), '.ifn-adv__badge' ),
			'title'   => array( __( 'Card title', 'iflynepal' ), '.ifn-adv__title' ),
			'text'    => array( __( 'Card text', 'iflynepal' ), '.ifn-adv__text' ),
			'fact'    => array( __( 'Facts', 'iflynepal' ), '.ifn-adv__fact dd' ),
			'price'   => array( __( 'Price', 'iflynepal' ), '.ifn-adv__price' ),
			'button'  => array( __( 'Button', 'iflynepal' ), '.ifn-adv__cta' ),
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

			if ( 'button' === $key ) {
				$this->add_control(
					'button_background',
					array(
						'label'     => __( 'Background', 'iflynepal' ),
						'type'      => $controls::COLOR,
						'selectors' => array( '{{WRAPPER}} .ifn-adv__cta' => 'background-color: {{VALUE}};' ),
					)
				);
			}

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
			'accent_color',
			array(
				'label'       => __( 'Accent colour', 'iflynepal' ),
				'type'        => $controls::COLOR,
				'selectors'   => array( '{{WRAPPER}} .ifn-adv' => '--ifn-adv-accent: {{VALUE}};' ),
				'description' => __( 'Lit effort bars, the badge, the button and the card border on hover.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'Line colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-adv' => '--ifn-adv-line: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'card_background',
			array(
				'label'     => __( 'Card background colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-adv__card' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'photo_height',
			array(
				'label'      => __( 'Photo height', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 160,
						'max' => 560,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-adv' => '--ifn-adv-photo: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => __( 'Text padding', 'iflynepal' ),
				'type'       => $controls::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .ifn-adv__body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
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
				'selectors'  => array( '{{WRAPPER}} .ifn-adv__card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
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
				'selectors'  => array( '{{WRAPPER}} .ifn-adv__list' => 'gap: {{SIZE}}{{UNIT}};' ),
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
	 * One typed value, or the package's own when nothing is typed.
	 *
	 * @param array  $card  Repeater row.
	 * @param string $key   Row key.
	 * @param int    $post  Package ID.
	 * @param string $field Package field to fall back to.
	 * @return string
	 */
	private function pick( $card, $key, $post, $field ) {
		$typed = isset( $card[ $key ] ) ? trim( (string) $card[ $key ] ) : '';

		if ( '' !== $typed || '' === $field ) {
			return $typed;
		}

		return trim( iflynepal_package_field( $post, $field ) );
	}

	/**
	 * Prints the cards.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$efforts  = $this->efforts();

		$items = array();

		foreach ( isset( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array() as $card ) {
			$post_id = isset( $card['package'] ) ? absint( $card['package'] ) : 0;

			// Only published packages are shown; a deleted, drafted or empty pick is skipped live and flagged in the editor.
			if ( ! $post_id || IFLYNEPAL_PACKAGE_POST_TYPE !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
				if ( $editing ) {
					$items[] = array( 'missing' => true );
				}

				continue;
			}

			$items[] = array(
				'missing' => false,
				'post_id' => $post_id,
				'card'    => $card,
			);
		}

		if ( ! $items ) {
			if ( $editing ) {
				echo '<div class="ifn-adv"><p class="ifn-adv-note">' . esc_html__( 'Adventure Cards: open Cards, add a card and pick a package.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$title_tag   = isset( $settings['title_tag'], $this->title_tags()[ $settings['title_tag'] ] ) ? $settings['title_tag'] : 'h3';
		$position    = isset( $settings['intro_position'], $this->intro_positions()[ $settings['intro_position'] ] ) ? $settings['intro_position'] : 'below';
		$photo_pos   = isset( $settings['photo_position'], $this->photo_positions()[ $settings['photo_position'] ] ) ? $settings['photo_position'] : 'top';
		$heading     = trim( (string) $settings['heading'] );
		$intro       = trim( (string) $settings['intro'] );
		$labels      = array(
			'length' => trim( (string) $settings['label_length'] ),
			'region' => trim( (string) $settings['label_region'] ),
			'effort' => trim( (string) $settings['label_effort'] ),
			'price'  => trim( (string) $settings['label_price'] ),
			'button' => trim( (string) $settings['label_button'] ),
		);

		printf( '<div class="ifn-adv ifn-adv--%s">', esc_attr( $photo_pos ) );

		if ( '' !== $heading || '' !== $intro ) {
			printf( '<div class="ifn-adv__head ifn-adv__head--%s">', esc_attr( $position ) );

			if ( '' !== $heading ) {
				printf( '<%1$s class="ifn-adv__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
			}

			if ( '' !== $intro ) {
				echo '<p class="ifn-adv__intro">' . esc_html( $intro ) . '</p>';
			}

			echo '</div>';
		}

		echo '<ul class="ifn-adv__list">';

		foreach ( $items as $item ) {
			if ( $item['missing'] ) {
				echo '<li class="ifn-adv__card"><p class="ifn-adv-note">' . esc_html__( 'This card\'s package is not published or no longer exists. It is hidden on the live page; pick another or remove the card.', 'iflynepal' ) . '</p></li>';

				continue;
			}

			$this->render_card( $item['post_id'], $item['card'], $title_tag, $labels, $efforts );
		}

		echo '</ul></div>';
	}

	/**
	 * Prints one card.
	 *
	 * @param int    $post_id   Package.
	 * @param array  $card      Repeater row.
	 * @param string $title_tag Tag for the title.
	 * @param array  $labels    Wording for the fact labels, the price and the button.
	 * @param array  $efforts   Effort wording by level.
	 * @return void
	 */
	private function render_card( $post_id, $card, $title_tag, $labels, $efforts ) {
		$title = isset( $card['title'] ) ? trim( (string) $card['title'] ) : '';
		$title = '' !== $title ? $title : get_the_title( $post_id );
		$badge = $this->pick( $card, 'badge', $post_id, 'pill' );
		$text  = $this->pick( $card, 'text', $post_id, 'peek' );
		$len   = $this->pick( $card, 'length', $post_id, 'duration' );
		$place = $this->pick( $card, 'region', $post_id, 'suitability' );
		$price = $this->pick( $card, 'price', $post_id, 'price' );
		$level = isset( $card['effort'], $efforts[ $card['effort'] ] ) ? (int) $card['effort'] : 0;

		$image_id = isset( $card['image']['id'] ) ? absint( $card['image']['id'] ) : 0;

		if ( ! $image_id ) {
			$image_id = (int) get_post_thumbnail_id( $post_id );
		}

		$alt   = $image_id ? trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ) : '';
		$image = $image_id ? wp_get_attachment_image(
			$image_id,
			'large',
			false,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
				'sizes'    => '(max-width: 980px) 100vw, 640px',
				'alt'      => '' !== $alt ? $alt : $title,
			)
		) : '';

		echo '<li class="ifn-adv__card">';

		if ( '' !== $image ) {
			echo '<figure class="ifn-adv__photo">' . $image . '</figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup.
		} else {
			echo '<div class="ifn-adv__photo" aria-hidden="true"></div>';
		}

		echo '<div class="ifn-adv__body">';

		if ( '' !== $badge ) {
			echo '<span class="ifn-adv__badge">' . esc_html( $badge ) . '</span>';
		}

		printf(
			'<%1$s class="ifn-adv__title"><a href="%2$s">%3$s</a></%1$s>',
			esc_attr( $title_tag ),
			esc_url( get_permalink( $post_id ) ),
			esc_html( $title )
		);

		if ( '' !== $text ) {
			echo '<p class="ifn-adv__text">' . $this->text_html( $text ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
		}

		$facts = array();

		if ( '' !== $len ) {
			$facts[] = array( $labels['length'], esc_html( $len ), '' );
		}

		if ( '' !== $place ) {
			$facts[] = array( $labels['region'], esc_html( $place ), '' );
		}

		if ( $level ) {
			$bars = '';

			for ( $i = 1; $i <= 4; $i++ ) {
				$bars .= '<i class="' . ( $i <= $level ? 'is-on' : '' ) . '"></i>';
			}

			$facts[] = array( $labels['effort'], esc_html( $efforts[ (string) $level ] ), '<span class="ifn-adv__effort" aria-hidden="true">' . $bars . '</span>' );
		}

		if ( $facts ) {
			echo '<dl class="ifn-adv__facts">';

			foreach ( $facts as $fact ) {
				// Values are escaped above; the meter is built from fixed markup.
				echo '<div class="ifn-adv__fact"><dt>' . esc_html( $fact[0] ) . '</dt><dd>' . $fact[1] . $fact[2] . '</dd></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}

			echo '</dl>';
		}

		if ( '' !== $price || '' !== $labels['button'] ) {
			echo '<div class="ifn-adv__foot">';

			if ( '' !== $price ) {
				echo '<span class="ifn-adv__price">';

				if ( '' !== $labels['price'] ) {
					echo '<small>' . esc_html( $labels['price'] ) . '</small>';
				}

				echo esc_html( $price ) . '</span>';
			} else {
				echo '<span></span>';
			}

			if ( '' !== $labels['button'] ) {
				echo '<span class="ifn-adv__cta" aria-hidden="true">' . esc_html( $labels['button'] ) . '</span>';
			}

			echo '</div>';
		}

		echo '</div></li>';
	}
}
