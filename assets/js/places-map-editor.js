/**
 * Place-search control for the Places Map widget (Elementor editor).
 *
 * The editor types a place name and presses Enter or Search; the server
 * (admin-ajax, see includes/elementor/places-map.php) asks Nominatim and
 * returns up to five places in Nepal. Clicking one stores its name, latitude
 * and longitude in the control. Nothing is searched while typing.
 */
( function ( $ ) {
	'use strict';

	var cfg = window.iflynepalPlacesMap || {};
	var i18n = cfg.i18n || {};

	$( window ).on( 'elementor:init', function () {
		var View = elementor.modules.controls.BaseMultiple.extend( {

			ui: function () {
				return {
					search: '.ifn-place-search__input',
					go: '.ifn-place-search__go',
					state: '.ifn-place-search__state',
					results: '.ifn-place-search__results'
				};
			},

			events: function () {
				return {
					'click @ui.go': 'onSearch',
					'keydown @ui.search': 'onKey'
				};
			},

			onReady: function () {
				this.ui.go.text( i18n.search || 'Search' );
				this.showSelected();
			},

			// The saved value is drawn by showSelected(); there is no input to fill.
			applySavedValue: function () {
				this.showSelected();
			},

			onKey: function ( event ) {
				if ( 13 === event.which ) {
					event.preventDefault();
					this.onSearch();
				}
			},

			showSelected: function () {
				var value = this.getControlValue() || {};
				var $state = this.ui.state;

				$state.empty();

				if ( ! value.name || '' === String( value.lat ) || '' === String( value.lng ) ) {
					return;
				}

				var $clear = $( '<button type="button" class="elementor-button elementor-button-default"></button>' ).text( i18n.clear || 'Clear' );
				var self = this;

				$clear.on( 'click', function () {
					self.setValue( { name: '', lat: '', lng: '' } );
					self.showSelected();
				} );

				$state
					.append( $( '<strong></strong>' ).text( ( i18n.selected || 'Selected' ) + ': ' + value.name ) )
					.append( $( '<div></div>' ).text( value.lat + ', ' + value.lng ) )
					.append( $clear );
			},

			onSearch: function () {
				var self = this;
				var query = $.trim( this.ui.search.val() );

				this.ui.results.empty();

				if ( query.length < 2 ) {
					return;
				}

				this.ui.state.text( i18n.searching || 'Searching…' );

				$.post( cfg.ajaxUrl, {
					action: cfg.action,
					nonce: cfg.nonce,
					q: query
				} )
					.done( function ( response ) {
						var places = response && response.success && response.data ? response.data.places : [];

						self.showSelected();

						if ( ! places || ! places.length ) {
							self.ui.state.append( $( '<div></div>' ).text( i18n.none || 'No place found.' ) );
							return;
						}

						$.each( places, function ( index, place ) {
							var $item = $( '<li></li>' );
							var $pick = $( '<button type="button" class="ifn-place-search__pick"></button>' )
								.text( place.label || place.name )
								.on( 'click', function () {
									self.setValue( {
										name: place.name,
										lat: String( place.lat ),
										lng: String( place.lng )
									} );
									self.ui.results.empty();
									self.showSelected();
								} );

							self.ui.results.append( $item.append( $pick ) );
						} );
					} )
					.fail( function () {
						self.ui.state.text( i18n.failed || 'The search failed.' );
					} );
			}
		} );

		elementor.addControlView( 'iflynepal_place_search', View );
	} );
}( jQuery ) );
