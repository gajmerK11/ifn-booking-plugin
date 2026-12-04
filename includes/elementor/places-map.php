<?php
/**
 * Places Map: wiring, place search and assets.
 *
 * The widget draws an OpenStreetMap of Nepal with one pin per place, next to a
 * list of the same places with a description each. Editors find a place by
 * name in the widget; the search goes through this file's AJAX endpoint, which
 * asks Nominatim (OpenStreetMap's lookup service) on the server, so editors'
 * browsers never call it directly and visitors never call it at all. Only the
 * map tiles are fetched by a visitor's browser.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stylesheet, script and editor-script handles.
 */
const IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_STYLE  = 'iflynepal-leaflet';
const IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_SCRIPT = 'iflynepal-leaflet';
const IFLYNEPAL_BOOKING_PLACES_MAP_STYLE          = 'iflynepal-places-map';
const IFLYNEPAL_BOOKING_PLACES_MAP_SCRIPT         = 'iflynepal-places-map';
const IFLYNEPAL_BOOKING_PLACES_MAP_EDITOR_SCRIPT  = 'iflynepal-places-map-editor';

/**
 * Default map tiles and the credit that must be shown with them.
 */
const IFLYNEPAL_BOOKING_PLACES_MAP_TILES       = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
const IFLYNEPAL_BOOKING_PLACES_MAP_ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';

/**
 * AJAX action name of the place search.
 */
const IFLYNEPAL_BOOKING_PLACES_MAP_AJAX = 'iflynepal_places_search';

/**
 * Registers the widget.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 * @return void
 */
function iflynepal_booking_places_map_register_widget( $widgets_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-places-map-widget.php';

	$widgets_manager->register( new IFly_Nepal_Places_Map_Widget() );
}
add_action( 'elementor/widgets/register', 'iflynepal_booking_places_map_register_widget' );

/**
 * Registers the place-search control the widget uses.
 *
 * @since 1.0.0
 *
 * @param \Elementor\Controls_Manager $controls_manager Elementor controls manager.
 * @return void
 */
function iflynepal_booking_places_map_register_control( $controls_manager ) {
	require_once IFLYNEPAL_BOOKING_DIR . 'includes/elementor/class-ifly-nepal-place-search-control.php';

	$controls_manager->register( new IFly_Nepal_Place_Search_Control() );
}
add_action( 'elementor/controls/register', 'iflynepal_booking_places_map_register_control' );

/**
 * Registers the front end's styles and scripts. Elementor prints them only on
 * pages that hold the widget (the widget lists them as dependencies).
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_places_map_register_assets() {
	wp_register_style(
		IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/vendor/leaflet/leaflet.css',
		array(),
		'1.9.4'
	);

	wp_register_style(
		IFLYNEPAL_BOOKING_PLACES_MAP_STYLE,
		IFLYNEPAL_BOOKING_URL . 'assets/css/places-map.css',
		array( IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_STYLE ),
		iflynepal_booking_asset_version( 'assets/css/places-map.css' )
	);

	wp_register_script(
		IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_SCRIPT,
		IFLYNEPAL_BOOKING_URL . 'assets/vendor/leaflet/leaflet.js',
		array(),
		'1.9.4',
		true
	);

	wp_register_script(
		'iflynepal-nepal-outline',
		IFLYNEPAL_BOOKING_URL . 'assets/js/nepal-outline.js',
		array(),
		iflynepal_booking_asset_version( 'assets/js/nepal-outline.js' ),
		true
	);

	wp_register_script(
		IFLYNEPAL_BOOKING_PLACES_MAP_SCRIPT,
		IFLYNEPAL_BOOKING_URL . 'assets/js/places-map.js',
		array( IFLYNEPAL_BOOKING_PLACES_MAP_LEAFLET_SCRIPT, 'iflynepal-nepal-outline', 'elementor-frontend' ),
		iflynepal_booking_asset_version( 'assets/js/places-map.js' ),
		true
	);
}
add_action( 'elementor/frontend/after_register_styles', 'iflynepal_booking_places_map_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'iflynepal_booking_places_map_register_assets' );

/**
 * Loads the place-search control's script in the editor, with the address and
 * nonce it needs.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_places_map_editor_scripts() {
	if ( ! iflynepal_booking_elementor_user_can() ) {
		return;
	}

	wp_enqueue_script(
		IFLYNEPAL_BOOKING_PLACES_MAP_EDITOR_SCRIPT,
		IFLYNEPAL_BOOKING_URL . 'assets/js/places-map-editor.js',
		array( 'jquery' ),
		iflynepal_booking_asset_version( 'assets/js/places-map-editor.js' ),
		true
	);

	wp_localize_script(
		IFLYNEPAL_BOOKING_PLACES_MAP_EDITOR_SCRIPT,
		'iflynepalPlacesMap',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'action'  => IFLYNEPAL_BOOKING_PLACES_MAP_AJAX,
			'nonce'   => wp_create_nonce( IFLYNEPAL_BOOKING_PLACES_MAP_AJAX ),
			'i18n'    => array(
				'search'    => __( 'Search', 'iflynepal' ),
				'searching' => __( 'Searching…', 'iflynepal' ),
				'none'      => __( 'No place found in Nepal. Try another spelling.', 'iflynepal' ),
				'failed'    => __( 'The search failed. Try again in a moment.', 'iflynepal' ),
				'selected'  => __( 'Selected', 'iflynepal' ),
				'clear'     => __( 'Clear', 'iflynepal' ),
			),
		)
	);
}
add_action( 'elementor/editor/after_enqueue_scripts', 'iflynepal_booking_places_map_editor_scripts' );

/**
 * Whether a coordinate pair lies inside Nepal's bounding box (with a margin).
 *
 * @since 1.0.0
 *
 * @param float $lat Latitude.
 * @param float $lng Longitude.
 * @return bool
 */
function iflynepal_booking_places_map_in_nepal( $lat, $lng ) {
	return $lat >= 26.0 && $lat <= 31.0 && $lng >= 79.5 && $lng <= 88.7;
}

/**
 * The place-search AJAX endpoint.
 *
 * Guarded four ways: a logged-in user, the Elementor capability, a nonce, and a
 * one-request-per-second limit (Nominatim's own rule), and every answer is
 * cached for a day, so a repeated search costs nothing. The query is cut to
 * Nepal. Only names and coordinates are returned.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_places_map_search() {
	if ( ! is_user_logged_in() || ! iflynepal_booking_elementor_user_can() ) {
		wp_send_json_error( array( 'code' => 'forbidden' ), 403 );
	}

	check_ajax_referer( IFLYNEPAL_BOOKING_PLACES_MAP_AJAX, 'nonce' );

	$query = isset( $_POST['q'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['q'] ) ) ) : '';

	if ( strlen( $query ) < 2 || strlen( $query ) > 100 ) {
		wp_send_json_error( array( 'code' => 'bad_query' ), 400 );
	}

	$cache_key = 'ifn_ps_' . md5( strtolower( $query ) );
	$cached    = get_transient( $cache_key );

	if ( is_array( $cached ) ) {
		wp_send_json_success( array( 'places' => $cached ) );
	}

	// Nominatim allows one request a second: one lock for the whole site.
	if ( get_transient( 'ifn_ps_lock' ) ) {
		wp_send_json_error( array( 'code' => 'slow_down' ), 429 );
	}

	set_transient( 'ifn_ps_lock', 1, 2 );

	$response = wp_remote_get(
		add_query_arg(
			array(
				'format'       => 'jsonv2',
				'countrycodes' => 'np',
				'limit'        => 5,
				'q'            => $query,
			),
			'https://nominatim.openstreetmap.org/search'
		),
		array(
			'timeout'    => 8,
			'user-agent' => 'iFlyNepal-WordPress-PlacesMap/1.0 (' . home_url( '/' ) . ')',
			'headers'    => array( 'Accept-Language' => 'en' ),
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		wp_send_json_error( array( 'code' => 'lookup_failed' ), 502 );
	}

	$rows   = json_decode( wp_remote_retrieve_body( $response ), true );
	$places = array();

	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		if ( ! isset( $row['lat'], $row['lon'] ) ) {
			continue;
		}

		$lat = (float) $row['lat'];
		$lng = (float) $row['lon'];

		if ( ! iflynepal_booking_places_map_in_nepal( $lat, $lng ) ) {
			continue;
		}

		$label = isset( $row['display_name'] ) ? sanitize_text_field( (string) $row['display_name'] ) : '';
		$name  = isset( $row['name'] ) && '' !== (string) $row['name'] ? sanitize_text_field( (string) $row['name'] ) : strtok( $label, ',' );

		$places[] = array(
			'name'  => (string) $name,
			'label' => $label,
			'lat'   => number_format( $lat, 6, '.', '' ),
			'lng'   => number_format( $lng, 6, '.', '' ),
		);
	}

	set_transient( $cache_key, $places, DAY_IN_SECONDS );

	wp_send_json_success( array( 'places' => $places ) );
}
add_action( 'wp_ajax_' . IFLYNEPAL_BOOKING_PLACES_MAP_AJAX, 'iflynepal_booking_places_map_search' );

/**
 * A little styling for the place-search control in the editor panel.
 *
 * @since 1.0.0
 *
 * @return void
 */
function iflynepal_booking_places_map_editor_styles() {
	wp_add_inline_style(
		'elementor-editor',
		'.ifn-place-search__results{margin:8px 0 0;padding:0;list-style:none}'
		. '.ifn-place-search__results li{margin:0 0 4px}'
		. '.ifn-place-search__pick{display:block;width:100%;padding:8px 10px;border:1px solid #4f5760;border-radius:3px;background:transparent;color:inherit;text-align:left;font-size:12px;line-height:1.4;cursor:pointer}'
		. '.ifn-place-search__pick:hover{background:rgba(255,255,255,.08)}'
		. '.ifn-place-search__state{margin-top:8px;font-size:12px}'
		. '.ifn-place-search__state .elementor-button{margin-top:6px}'
		. '.ifn-place-search .elementor-control-input-wrapper{display:flex;gap:6px}'
		. '.ifn-place-search__input{flex:1}'
	);
}
add_action( 'elementor/editor/after_enqueue_styles', 'iflynepal_booking_places_map_editor_styles' );
