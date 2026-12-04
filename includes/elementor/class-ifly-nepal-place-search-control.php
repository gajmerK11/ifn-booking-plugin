<?php
/**
 * Place-search control for Elementor.
 *
 * A search box and a result list. The editor types a place name, presses Enter
 * or Search, and clicks one result; the control then holds that place's name,
 * latitude and longitude. The drawing and the AJAX call are in
 * assets/js/places-map-editor.js.
 *
 * @package IFly_Nepal
 * @since   1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementor control holding one searched place.
 */
class IFly_Nepal_Place_Search_Control extends \Elementor\Control_Base_Multiple {

	/**
	 * Control type, matched by the editor script.
	 *
	 * @return string
	 */
	public function get_type() {
		return 'iflynepal_place_search';
	}

	/**
	 * The value is one place: name and coordinates.
	 *
	 * @return array{name: string, lat: string, lng: string}
	 */
	public function get_default_value() {
		return array(
			'name' => '',
			'lat'  => '',
			'lng'  => '',
		);
	}

	/**
	 * Markup of the control in the panel; the script fills the results.
	 *
	 * @return void
	 */
	public function content_template() {
		$uid = $this->get_control_uid();
		?>
		<div class="elementor-control-field ifn-place-search">
			<label for="<?php echo esc_attr( $uid ); ?>" class="elementor-control-title">{{{ data.label }}}</label>
			<div class="elementor-control-input-wrapper">
				<input id="<?php echo esc_attr( $uid ); ?>" type="text" class="ifn-place-search__input" maxlength="100" placeholder="{{ data.placeholder }}" />
				<button type="button" class="elementor-button elementor-button-default ifn-place-search__go"></button>
			</div>
			<div class="ifn-place-search__state"></div>
			<ul class="ifn-place-search__results"></ul>
		</div>
		<# if ( data.description ) { #>
			<div class="elementor-control-field-description">{{{ data.description }}}</div>
		<# } #>
		<?php
	}
}
