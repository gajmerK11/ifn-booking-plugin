/**
 * Places Map widget (front end).
 *
 * Draws an OpenStreetMap of Nepal with one marker per place. Leaflet is bundled
 * with the plugin (assets/vendor/leaflet). The map starts only when it scrolls
 * into view; the place list beside it is plain HTML and needs none of this.
 */
( function ( $ ) {
	'use strict';

	// South-west and north-east corners of Nepal, taken from the outline.
	var NEPAL = [ [ 26.34, 80.03 ], [ 30.42, 88.18 ] ];
	// A rectangle around the whole world; Nepal is cut out of it to make the mask.
	var WORLD = [ [ -89, -179 ], [ -89, 179 ], [ 89, 179 ], [ 89, -179 ] ];
	var OFFSETS = {
		dot: { right: [ 17, 0 ], left: [ -17, 0 ], top: [ 0, -17 ], bottom: [ 0, 17 ] },
		pin: { right: [ 19, -18 ], left: [ -19, -18 ], top: [ 0, -42 ], bottom: [ 0, 4 ] }
	};

	var SVG_NS = 'http://www.w3.org/2000/svg';
	var uid = 0;

	// Fine patterns for the area outside Nepal. Lines and shapes take their colour from --ifn-contour.
	var PATTERNS = {
		contours: {
			width: 200,
			height: 140,
			lines: [
				'M0 20 C40 0 80 40 120 20 S180 8 200 20',
				'M0 55 C30 35 90 75 130 52 S178 44 200 55',
				'M0 92 C45 70 85 112 125 90 S180 82 200 92',
				'M0 128 C35 108 95 146 135 124 S182 118 200 128'
			]
		},
		mountains: {
			width: 48,
			height: 40,
			lines: [
				'M2 18 L9 6 L12 11 L16 4 L22 18',
				'M26 38 L33 26 L36 31 L40 24 L46 38'
			]
		},
		ridges: {
			width: 320,
			height: 120,
			shapes: [
				'M0 60 L40 40 L75 62 L125 18 L170 66 L215 40 L265 70 L320 60 L320 120 L0 120 Z',
				'M0 100 L55 76 L100 96 L155 70 L215 98 L270 82 L320 100 L320 120 L0 120 Z'
			]
		},
		dots: {
			width: 16,
			height: 16,
			dots: [ [ 8, 8, 1.5 ] ]
		}
	};

	function svgEl( name, attrs ) {
		var el = document.createElementNS( SVG_NS, name );

		Object.keys( attrs ).forEach( function ( key ) {
			el.setAttribute( key, attrs[ key ] );
		} );

		return el;
	}

	// Fills a copy of the cover polygon with an SVG pattern, so it shows only outside Nepal.
	function addPatternLayer( map, rings, pattern ) {
		var deco = window.L.polygon( rings, {
			pane: 'mask',
			className: 'ifn-places-map__deco',
			stroke: false,
			fillOpacity: 1,
			interactive: false
		} ).addTo( map );
		var svg = deco._renderer && deco._renderer._container;
		var path = deco.getElement();

		if ( ! svg || ! path ) {
			return;
		}

		uid++;

		var id = 'ifn-backdrop-' + uid;
		var defs = svgEl( 'defs', {} );

		pattern.setAttribute( 'id', id );
		pattern.setAttribute( 'patternUnits', 'userSpaceOnUse' );
		defs.appendChild( pattern );
		svg.insertBefore( defs, svg.firstChild );
		path.style.fill = 'url(#' + id + ')';
	}

	function addBackdrop( map, kind, rings ) {
		var spec = PATTERNS[ kind ];

		if ( ! spec ) {
			return;
		}

		var pattern = svgEl( 'pattern', { width: spec.width, height: spec.height } );

		( spec.lines || [] ).forEach( function ( d ) {
			pattern.appendChild( svgEl( 'path', {
				d: d,
				fill: 'none',
				'stroke-width': '1.2',
				'stroke-linecap': 'round',
				'stroke-linejoin': 'round',
				style: 'stroke:var(--ifn-contour)'
			} ) );
		} );

		( spec.shapes || [] ).forEach( function ( d ) {
			pattern.appendChild( svgEl( 'path', { d: d, stroke: 'none', style: 'fill:var(--ifn-contour)' } ) );
		} );

		( spec.dots || [] ).forEach( function ( dot ) {
			pattern.appendChild( svgEl( 'circle', { cx: dot[ 0 ], cy: dot[ 1 ], r: dot[ 2 ], style: 'fill:var(--ifn-contour)' } ) );
		} );

		addPatternLayer( map, rings, pattern );
	}

	// A large, faint word repeated across the cover (for example NEPAL).
	function addLettering( map, text, rings ) {
		var pattern = svgEl( 'pattern', { width: 520, height: 260 } );
		var word = svgEl( 'text', {
			x: 40,
			y: 150,
			'font-size': 120,
			'font-weight': 700,
			'letter-spacing': 8,
			transform: 'rotate(-10 260 130)',
			style: 'fill:var(--ifn-contour)'
		} );

		word.textContent = text;
		pattern.appendChild( word );
		addPatternLayer( map, rings, pattern );
	}

	function safeUrl( url ) {
		return /^(https?:\/\/|\/(?!\/))/i.test( url || '' ) ? url : '';
	}

	function fail( el, message ) {
		var note = document.createElement( 'p' );

		note.className = 'ifn-places-map__note';
		note.textContent = message;
		el.innerHTML = '';
		el.appendChild( note );
	}

	function start( root, el, cfg ) {
		var L = window.L;

		if ( ! L ) {
			fail( el, cfg.unavailable );
			return;
		}

		el.innerHTML = '';

		var map = L.map( el, {
			attributionControl: true,
			scrollWheelZoom: false,
			dragging: ! L.Browser.mobile,
			tap: false,
			maxBoundsViscosity: 1
		} );

		var bounds = L.latLngBounds( NEPAL );
		var loaded = 0;
		var errors = 0;
		var style = 'pin' === cfg.marker ? 'pin' : 'dot';
		var markers = [];

		map.attributionControl.setPrefix( false );

		L.tileLayer( cfg.tiles, {
			maxZoom: 12,
			bounds: bounds.pad( 0.05 ),
			attribution: cfg.attribution
		} )
			.on( 'tileload', function () {
				loaded++;
			} )
			.on( 'tileerror', function () {
				errors++;

				if ( 0 === loaded && errors >= 4 ) {
					fail( el, cfg.unavailable );
				}
			} )
			.addTo( map );

		map.fitBounds( bounds );
		map.setMinZoom( map.getBoundsZoom( bounds ) );
		map.setMaxBounds( bounds.pad( 0.08 ) );

		// Everything outside Nepal is covered, so only Nepal itself is shown.
		if ( window.iflynepalNepalOutline ) {
			map.createPane( 'mask' ).style.zIndex = 450;
			map.getPane( 'mask' ).style.pointerEvents = 'none';

			var rings = [ WORLD, window.iflynepalNepalOutline ];

			L.polygon( rings, {
				pane: 'mask',
				className: 'ifn-places-map__mask',
				stroke: false,
				fillOpacity: 1,
				interactive: false
			} ).addTo( map );

			addBackdrop( map, cfg.backdrop, rings );

			if ( cfg.lettering ) {
				addLettering( map, cfg.lettering, rings );
			}

			L.polygon( window.iflynepalNepalOutline, {
				pane: 'mask',
				className: 'ifn-places-map__border',
				fill: false,
				weight: 1.5,
				interactive: false
			} ).addTo( map );
		}

		// The page keeps scrolling over the map until the visitor clicks it.
		map.on( 'click', function () {
			map.scrollWheelZoom.enable();
		} );
		map.on( 'mouseout', function () {
			map.scrollWheelZoom.disable();
		} );

		( cfg.places || [] ).forEach( function ( place ) {
			var highlight = place.highlight ? ' is-highlight' : '';
			var url = safeUrl( place.url );
			var icon = L.divIcon( {
				className: 'ifn-places-map__marker ifn-places-map__marker--' + style + highlight,
				html: '<span></span>',
				iconSize: 'pin' === style ? [ 32, 40 ] : [ 22, 22 ],
				iconAnchor: 'pin' === style ? [ 16, 36 ] : [ 11, 11 ]
			} );
			var marker = L.marker( [ place.lat, place.lng ], {
				icon: icon,
				keyboard: !! url,
				riseOnHover: true
			} ).addTo( map );

			if ( place.label ) {
				var text = document.createElement( 'span' );

				text.textContent = place.label;
				marker.bindTooltip( text, {
					permanent: true,
					direction: OFFSETS[ style ][ place.side ] ? place.side : 'right',
					offset: OFFSETS[ style ][ place.side ] || OFFSETS[ style ].right,
					className: 'ifn-places-map__label',
					interactive: false
				} );
			}

			if ( url ) {
				marker.on( 'click', function () {
					window.location.href = url;
				} );
			}

			marker.on( 'mouseover', function () {
				setActive( root, place.index, true );
			} );
			marker.on( 'mouseout', function () {
				setActive( root, place.index, false );
			} );

			markers[ place.index ] = marker;
		} );

		// Hovering a list line lights up its marker.
		root.querySelectorAll( '.ifn-places-map__list li' ).forEach( function ( li ) {
			var marker = markers[ parseInt( li.getAttribute( 'data-place' ), 10 ) ];

			if ( ! marker ) {
				return;
			}

			li.addEventListener( 'mouseenter', function () {
				if ( marker.getElement() ) {
					marker.getElement().classList.add( 'is-active' );
				}
			} );
			li.addEventListener( 'mouseleave', function () {
				if ( marker.getElement() ) {
					marker.getElement().classList.remove( 'is-active' );
				}
			} );
		} );

		if ( window.ResizeObserver ) {
			new window.ResizeObserver( function () {
				map.invalidateSize();
			} ).observe( el );
		}
	}

	function setActive( root, index, on ) {
		var li = root.querySelector( '.ifn-places-map__list li[data-place="' + index + '"]' );

		if ( li ) {
			li.classList.toggle( 'is-active', on );
		}
	}

	function setup( root ) {
		var el = root.querySelector( '.ifn-places-map__map' );
		var cfg;

		if ( ! el || el.getAttribute( 'data-started' ) ) {
			return;
		}

		try {
			cfg = JSON.parse( el.getAttribute( 'data-config' ) );
		} catch ( e ) {
			return;
		}

		function go() {
			if ( el.getAttribute( 'data-started' ) ) {
				return;
			}

			el.setAttribute( 'data-started', '1' );
			start( root, el, cfg );
		}

		// In the editor, and where the browser cannot watch scrolling, start at once.
		if ( document.body.classList.contains( 'elementor-editor-active' ) || ! window.IntersectionObserver ) {
			go();
			return;
		}

		var observer = new window.IntersectionObserver( function ( entries ) {
			if ( entries.some( function ( entry ) {
				return entry.isIntersecting;
			} ) ) {
				observer.disconnect();
				go();
			}
		}, { rootMargin: '200px' } );

		observer.observe( el );
	}

	function register() {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/iflynepal-places-map.default', function ( $scope ) {
			setup( $scope[ 0 ] );
		} );
	}

	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		register();
	} else {
		$( window ).on( 'elementor/frontend/init', register );
	}
}( jQuery ) );
