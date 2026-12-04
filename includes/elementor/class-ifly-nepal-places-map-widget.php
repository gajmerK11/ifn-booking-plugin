<?php
/**
 * Places Map widget.
 *
 * An OpenStreetMap of Nepal with one pin per place, beside a list that says a
 * few words about each place. Places are found by name in the widget (see
 * IFly_Nepal_Place_Search_Control) and saved as a name and coordinates, so a
 * visitor's page never asks a lookup service anything; only the map tiles are
 * fetched, by the visitor's browser. The list is real text in the page, so it
 * stays whole when the map cannot load.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor widget: map and place list.
 */
class IFly_Nepal_Places_Map_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'iflynepal-places-map';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return __( 'Places Map', 'iflynepal' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-google-maps';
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
		return array( 'iflynepal', 'map', 'places', 'pins', 'openstreetmap', 'nepal', 'locations' );
	}

	/**
	 * Styles printed only on pages that hold this widget.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( IFLYNEPAL_BOOKING_PLACES_MAP_STYLE );
	}

	/**
	 * Script printed only on pages that hold this widget (it brings Leaflet).
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( IFLYNEPAL_BOOKING_PLACES_MAP_SCRIPT );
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
	 * Backdrops for the area outside Nepal.
	 *
	 * @return array<string,string>
	 */
	private function backdrops() {
		return array(
			'plain'     => __( 'Plain', 'iflynepal' ),
			'contours'  => __( 'Contour lines', 'iflynepal' ),
			'mountains' => __( 'Mountains', 'iflynepal' ),
			'ridges'    => __( 'Layered ridges', 'iflynepal' ),
			'dots'      => __( 'Dot grid', 'iflynepal' ),
		);
	}

	/**
	 * Sides a pin's label can sit on.
	 *
	 * @return array<string,string>
	 */
	private function label_sides() {
		return array(
			'right'  => __( 'Right of the pin', 'iflynepal' ),
			'left'   => __( 'Left of the pin', 'iflynepal' ),
			'top'    => __( 'Above the pin', 'iflynepal' ),
			'bottom' => __( 'Below the pin', 'iflynepal' ),
		);
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$controls = \Elementor\Controls_Manager::class;

		/* ---------------------------------------------------------------- Text. */
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Heading', 'iflynepal' ) ) );

		$this->add_control(
			'eyebrow',
			array(
				'label'       => __( 'Mini heading', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Across Nepal', 'iflynepal' ),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => __( 'Heading', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'placeholder' => __( 'Where Our Retreats Take Place', 'iflynepal' ),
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

		$this->end_controls_section();

		/* -------------------------------------------------------------- Places. */
		$this->start_controls_section( 'section_places', array( 'label' => __( 'Places', 'iflynepal' ) ) );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'place',
			array(
				'label'       => __( 'Find the place', 'iflynepal' ),
				'type'        => 'iflynepal_place_search',
				'placeholder' => __( 'e.g. Lumbini', 'iflynepal' ),
				'description' => __( 'Type a place name in Nepal, press Enter, then click the right result. Its pin is placed for you.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => __( 'Name in the list (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'description' => __( 'Left empty, the place\'s own name is used for the list and the pin label.', 'iflynepal' ),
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

		$repeater->add_control(
			'highlight',
			array(
				'label'        => __( 'Highlight colour', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
				'description'  => __( 'Uses the second pin colour, for an add-on place.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'label_side',
			array(
				'label'   => __( 'Pin label position', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => $this->label_sides(),
				'default' => 'right',
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => __( 'Link (optional)', 'iflynepal' ),
				'type'        => $controls::URL,
				'label_block' => true,
				'description' => __( 'Makes the pin and the list name a link.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'lat_manual',
			array(
				'label'       => __( 'Latitude, by hand (optional)', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'separator'   => 'before',
				'description' => __( 'Only to correct a pin. Needs both latitude and longitude, e.g. 27.7172 and 85.3240.', 'iflynepal' ),
			)
		);

		$repeater->add_control(
			'lng_manual',
			array(
				'label' => __( 'Longitude, by hand (optional)', 'iflynepal' ),
				'type'  => $controls::TEXT,
			)
		);

		$this->add_control(
			'places',
			array(
				'label'         => __( 'Places', 'iflynepal' ),
				'type'          => $controls::REPEATER,
				'fields'        => $repeater->get_controls(),
				'title_field'   => '{{ title || ( place && place.name ) || "Place" }}',
				'prevent_empty' => false,
			)
		);

		$this->end_controls_section();

		/* ----------------------------------------------------------------- Map. */
		$this->start_controls_section( 'section_map', array( 'label' => __( 'Map', 'iflynepal' ) ) );

		$this->add_control(
			'marker_style',
			array(
				'label'   => __( 'Marker style', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => array(
					'dot' => __( 'Dot', 'iflynepal' ),
					'pin' => __( 'Pin', 'iflynepal' ),
				),
				'default' => 'dot',
			)
		);

		$this->add_control(
			'map_side',
			array(
				'label'   => __( 'Map side', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => array(
					'left'  => __( 'Left', 'iflynepal' ),
					'right' => __( 'Right', 'iflynepal' ),
				),
				'default' => 'left',
			)
		);

		$this->add_responsive_control(
			'map_height',
			array(
				'label'      => __( 'Map height', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 240,
						'max' => 900,
					),
					'vh' => array(
						'min' => 30,
						'max' => 100,
					),
				),
				'default'    => array(
					'size' => 460,
					'unit' => 'px',
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-places-map__map' => 'height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'map_tone',
			array(
				'label'   => __( 'Map tone', 'iflynepal' ),
				'type'    => $controls::SELECT,
				'options' => array(
					'light' => __( 'Light (OpenStreetMap as it is)', 'iflynepal' ),
					'dark'  => __( 'Dark (for dark pages)', 'iflynepal' ),
				),
				'default' => 'light',
			)
		);

		$this->add_control(
			'backdrop',
			array(
				'label'       => __( 'Backdrop outside Nepal', 'iflynepal' ),
				'type'        => $controls::SELECT,
				'options'     => $this->backdrops(),
				'default'     => 'contours',
				'description' => __( 'The covered area around Nepal. Every choice except Plain also adds a soft glow along the border.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'backdrop_shade',
			array(
				'label'        => __( 'Soft shade toward the map edges', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'backdrop_lettering',
			array(
				'label'        => __( 'Faint lettering in the backdrop', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'lettering_text',
			array(
				'label'     => __( 'Lettering', 'iflynepal' ),
				'type'      => $controls::TEXT,
				'default'   => 'NEPAL',
				'condition' => array( 'backdrop_lettering' => 'yes' ),
			)
		);

		$this->add_control(
			'compass',
			array(
				'label'        => __( 'Compass mark', 'iflynepal' ),
				'type'         => $controls::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'compass_corner',
			array(
				'label'     => __( 'Compass corner', 'iflynepal' ),
				'type'      => $controls::SELECT,
				'options'   => array(
					'tl' => __( 'Top left', 'iflynepal' ),
					'tr' => __( 'Top right', 'iflynepal' ),
					'bl' => __( 'Bottom left', 'iflynepal' ),
					'br' => __( 'Bottom right', 'iflynepal' ),
				),
				'default'   => 'tl',
				'condition' => array( 'compass' => 'yes' ),
			)
		);

		$this->add_control(
			'tile_url',
			array(
				'label'       => __( 'Map tiles address', 'iflynepal' ),
				'type'        => $controls::TEXT,
				'label_block' => true,
				'default'     => IFLYNEPAL_BOOKING_PLACES_MAP_TILES,
				'separator'   => 'before',
				'description' => __( 'Must be https and contain {z}, {x} and {y}. Keep the default (OpenStreetMap) unless a tile provider has been arranged.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'attribution',
			array(
				'label'       => __( 'Map credit', 'iflynepal' ),
				'type'        => $controls::TEXTAREA,
				'rows'        => 3,
				'default'     => IFLYNEPAL_BOOKING_PLACES_MAP_ATTRIBUTION,
				'description' => __( 'Shown on the map. OpenStreetMap requires its credit; change it only together with the tiles address.', 'iflynepal' ),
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
			'eyebrow' => array( __( 'Mini heading', 'iflynepal' ), '.ifn-places-map__eyebrow' ),
			'heading' => array( __( 'Heading', 'iflynepal' ), '.ifn-places-map__heading' ),
			'name'    => array( __( 'Place name', 'iflynepal' ), '.ifn-places-map__name' ),
			'desc'    => array( __( 'Place description', 'iflynepal' ), '.ifn-places-map__desc' ),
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
			'style_map',
			array(
				'label' => __( 'Map and pins', 'iflynepal' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'marker_color',
			array(
				'label'     => __( 'Pin colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-pin: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'marker_highlight_color',
			array(
				'label'     => __( 'Highlight pin colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-pin-highlight: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => __( 'Pin label colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map .ifn-places-map__label' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => __( 'List divider colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map__list li' => 'border-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'mask_color',
			array(
				'label'       => __( 'Colour outside Nepal', 'iflynepal' ),
				'type'        => $controls::COLOR,
				'selectors'   => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-mask: {{VALUE}};' ),
				'description' => __( 'Everything outside Nepal is covered with this colour. Match it to the section background.', 'iflynepal' ),
			)
		);

		$this->add_control(
			'border_color',
			array(
				'label'     => __( 'Nepal border colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-border: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'contour_color',
			array(
				'label'     => __( 'Backdrop line colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-contour: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'shade_color',
			array(
				'label'     => __( 'Edge shade colour', 'iflynepal' ),
				'type'      => $controls::COLOR,
				'selectors' => array( '{{WRAPPER}} .ifn-places-map' => '--ifn-shade: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'map_radius',
			array(
				'label'      => __( 'Map corner radius', 'iflynepal' ),
				'type'       => $controls::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'selectors'  => array( '{{WRAPPER}} .ifn-places-map__map' => 'border-radius: {{SIZE}}{{UNIT}};' ),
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
	 * The places with a usable position, ready to draw.
	 *
	 * A position typed by hand (both numbers) wins over the searched one. Rows
	 * with no position, or one outside Nepal, are left out.
	 *
	 * @param array $rows Repeater rows.
	 * @return array<int,array<string,mixed>>
	 */
	private function usable_places( $rows ) {
		$places = array();

		foreach ( $rows as $row ) {
			$found = isset( $row['place'] ) && is_array( $row['place'] ) ? $row['place'] : array();
			$lat   = '';
			$lng   = '';

			if ( isset( $row['lat_manual'], $row['lng_manual'] ) && is_numeric( trim( (string) $row['lat_manual'] ) ) && is_numeric( trim( (string) $row['lng_manual'] ) ) ) {
				$lat = (float) trim( (string) $row['lat_manual'] );
				$lng = (float) trim( (string) $row['lng_manual'] );
			} elseif ( isset( $found['lat'], $found['lng'] ) && is_numeric( $found['lat'] ) && is_numeric( $found['lng'] ) ) {
				$lat = (float) $found['lat'];
				$lng = (float) $found['lng'];
			}

			if ( '' === $lat || ! iflynepal_booking_places_map_in_nepal( $lat, $lng ) ) {
				continue;
			}

			$title = isset( $row['title'] ) ? trim( (string) $row['title'] ) : '';

			if ( '' === $title && isset( $found['name'] ) ) {
				$title = trim( (string) $found['name'] );
			}

			$side = isset( $row['label_side'], $this->label_sides()[ $row['label_side'] ] ) ? $row['label_side'] : 'right';
			$url  = isset( $row['link']['url'] ) ? esc_url_raw( (string) $row['link']['url'] ) : '';

			$places[] = array(
				'lat'         => round( $lat, 6 ),
				'lng'         => round( $lng, 6 ),
				'title'       => $title,
				'description' => isset( $row['description'] ) ? trim( (string) $row['description'] ) : '',
				'highlight'   => isset( $row['highlight'] ) && 'yes' === $row['highlight'],
				'side'        => $side,
				'url'         => $url,
			);
		}

		return $places;
	}

	/**
	 * Prints the map and the list.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$editing  = \Elementor\Plugin::$instance->editor->is_edit_mode();
		$rows     = isset( $settings['places'] ) && is_array( $settings['places'] ) ? $settings['places'] : array();
		$places   = $this->usable_places( $rows );

		if ( ! $places ) {
			if ( $editing ) {
				echo '<div class="ifn-places-map"><p class="ifn-places-map__note">' . esc_html__( 'Places Map: add a place, search for it and click the right result.', 'iflynepal' ) . '</p></div>';
			}

			return;
		}

		$heading_tag = isset( $settings['heading_tag'], $this->heading_tags()[ $settings['heading_tag'] ] ) ? $settings['heading_tag'] : 'h2';
		$marker      = ( isset( $settings['marker_style'] ) && 'pin' === $settings['marker_style'] ) ? 'pin' : 'dot';
		$side        = ( isset( $settings['map_side'] ) && 'right' === $settings['map_side'] ) ? 'right' : 'left';
		$tone        = ( isset( $settings['map_tone'] ) && 'dark' === $settings['map_tone'] ) ? 'dark' : 'light';
		$backdrop    = isset( $settings['backdrop'], $this->backdrops()[ $settings['backdrop'] ] ) ? $settings['backdrop'] : 'contours';
		$shade       = isset( $settings['backdrop_shade'] ) && 'yes' === $settings['backdrop_shade'];
		$lettering   = ( isset( $settings['backdrop_lettering'] ) && 'yes' === $settings['backdrop_lettering'] ) ? trim( (string) $settings['lettering_text'] ) : '';
		$compass     = isset( $settings['compass'] ) && 'yes' === $settings['compass'];
		$corner      = ( isset( $settings['compass_corner'] ) && in_array( $settings['compass_corner'], array( 'tl', 'tr', 'bl', 'br' ), true ) ) ? $settings['compass_corner'] : 'tl';
		$eyebrow     = trim( (string) $settings['eyebrow'] );
		$heading     = trim( (string) $settings['heading'] );

		$tiles = isset( $settings['tile_url'] ) ? esc_url_raw( (string) $settings['tile_url'] ) : '';

		if ( 0 !== strpos( $tiles, 'https://' ) || false === strpos( $tiles, '{z}' ) || false === strpos( $tiles, '{x}' ) || false === strpos( $tiles, '{y}' ) ) {
			$tiles = IFLYNEPAL_BOOKING_PLACES_MAP_TILES;
		}

		$credit = isset( $settings['attribution'] ) ? trim( (string) $settings['attribution'] ) : '';
		$credit = wp_kses(
			'' !== $credit ? $credit : IFLYNEPAL_BOOKING_PLACES_MAP_ATTRIBUTION,
			array( 'a' => array( 'href' => true ) )
		);

		$config = array(
			'marker'      => $marker,
			'tone'        => $tone,
			'backdrop'    => $backdrop,
			'lettering'   => $lettering,
			'tiles'       => $tiles,
			'attribution' => $credit,
			'places'      => array(),
			'unavailable' => __( 'The map could not be loaded. The places are listed beside it.', 'iflynepal' ),
		);

		foreach ( $places as $index => $place ) {
			$config['places'][] = array(
				'lat'       => $place['lat'],
				'lng'       => $place['lng'],
				'label'     => $place['title'],
				'side'      => $place['side'],
				'highlight' => $place['highlight'],
				'url'       => $place['url'],
				'index'     => $index,
			);
		}

		$label = '' !== $heading ? $heading : __( 'Map of Nepal with the places listed beside it', 'iflynepal' );

		printf( '<div class="ifn-places-map ifn-places-map--map-%1$s ifn-places-map--%2$s ifn-places-map--backdrop-%3$s%4$s">', esc_attr( $side ), esc_attr( $marker ), esc_attr( $backdrop ), $shade ? ' ifn-places-map--shade' : '' );

		echo '<div class="ifn-places-map__map-wrap">';

		if ( $compass ) {
			printf(
				'<div class="ifn-places-map__compass ifn-places-map__compass--%s" aria-hidden="true"><svg viewBox="0 -8 64 72" width="56" height="62" focusable="false"><circle cx="32" cy="32" r="26" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M32 8 L38 32 L32 28 L26 32 Z" fill="currentColor"/><path d="M32 56 L26 32 L32 36 L38 32 Z" fill="currentColor" opacity=".35"/><text x="32" y="3" text-anchor="middle" font-size="10" font-weight="700" fill="currentColor">N</text></svg></div>',
				esc_attr( $corner )
			);
		}

		printf(
			'<div class="ifn-places-map__map ifn-places-map__map--%1$s" role="region" aria-label="%2$s" data-config="%3$s"><noscript><p class="ifn-places-map__note">%4$s</p></noscript></div>',
			esc_attr( $tone ),
			esc_attr( $label ),
			esc_attr( (string) wp_json_encode( $config ) ),
			esc_html( $config['unavailable'] )
		);
		echo '</div>';

		echo '<div class="ifn-places-map__text">';

		if ( '' !== $eyebrow ) {
			echo '<span class="ifn-places-map__eyebrow">' . esc_html( $eyebrow ) . '</span>';
		}

		if ( '' !== $heading ) {
			printf( '<%1$s class="ifn-places-map__heading">%2$s</%1$s>', esc_attr( $heading_tag ), esc_html( $heading ) );
		}

		echo '<ul class="ifn-places-map__list">';

		foreach ( $places as $index => $place ) {
			printf(
				'<li data-place="%1$d"><i class="ifn-places-map__dot%2$s" aria-hidden="true"></i><span>',
				(int) $index,
				$place['highlight'] ? ' ifn-places-map__dot--highlight' : ''
			);

			$name = esc_html( $place['title'] . ( '' !== $place['description'] ? ':' : '' ) );

			if ( '' !== $place['url'] ) {
				$name = '<a href="' . esc_url( $place['url'] ) . '">' . $name . '</a>';
			}

			echo '<b class="ifn-places-map__name">' . $name . '</b>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.

			if ( '' !== $place['description'] ) {
				echo ' <span class="ifn-places-map__desc">' . $this->description_html( $place['description'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- passed through wp_kses.
			}

			echo '</span></li>';
		}

		echo '</ul></div></div>';
	}
}
