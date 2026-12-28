( function () {
	'use strict';

	var fa = function ( n ) {
		return String( n ).replace( /\d/g, function ( d ) { return '۰۱۲۳۴۵۶۷۸۹'[ d ]; } );
	};
	var all = function ( root, sel ) { return Array.prototype.slice.call( root.querySelectorAll( sel ) ); };

	var init = {
		'.ms-header': function ( el ) {
			var burger = el.querySelector( '.ms-burger' );
			var toggle = function ( open ) {
				el.classList.toggle( 'is-open', open );
				burger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			};
			burger.addEventListener( 'click', function () { toggle( ! el.classList.contains( 'is-open' ) ); } );
			all( el, '.ms-nav a' ).forEach( function ( a ) { a.addEventListener( 'click', function () { toggle( false ); } ); } );
		},

		'.ms-hero': function ( el ) {
			var tabs = all( el, '.ms-calc__tab' );
			tabs.forEach( function ( tab ) {
				tab.addEventListener( 'click', function () {
					tabs.forEach( function ( t ) {
						t.classList.toggle( 'is-active', t === tab );
						t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' );
					} );
					var d = tab.dataset, has = !! d.from;
					el.querySelector( '.ms-calc__caption' ).textContent = has ? d.caption : '';
					el.querySelector( '[data-from]:not(button)' ).textContent = d.from;
					el.querySelector( '[data-to]:not(button)' ).textContent = d.to;
					el.querySelector( '.ms-calc__range' ).hidden = ! has;
					el.querySelector( '.ms-calc__none' ).hidden = has;
				} );
			} );
		},

		'.ms-ba': function ( el ) {
			all( el, '.ms-ba__card' ).forEach( function ( card ) {
				var buttons = all( card, '.ms-ba__btn' );
				buttons.forEach( function ( button ) {
					button.addEventListener( 'click', function () {
						var after = 'after' === button.dataset.show;
						card.classList.toggle( 'is-after', after );
						card.querySelector( '.ms-ba__label' ).textContent = after ? card.dataset.after : card.dataset.before;
						buttons.forEach( function ( b ) { b.disabled = b === button; } );
					} );
				} );
			} );
		},

		'.ms-compare': function ( el ) {
			all( el, '.ms-flip' ).forEach( function ( card ) {
				card.addEventListener( 'click', function ( e ) {
					var flipped = card.classList.toggle( 'is-flipped' );
					var front = card.querySelector( '.ms-flip__front' ), back = card.querySelector( '.ms-flip__back' );
					front.inert = flipped;
					back.inert = ! flipped;
					// Keyboard users follow the face that is now visible.
					if ( 0 === e.detail ) {
						card.querySelector( flipped ? '.ms-flip__close' : '.ms-flip__more' ).focus( { preventScroll: true } );
					}
				} );
			} );
		},

		'.ms-t': function ( el ) {
			var slides = all( el, '.ms-t__slide' ), nums = el.querySelector( '.ms-t__nums' );
			var index = 0, timer = 0, count = slides.length;
			if ( count < 2 ) { return; }

			var pages = function () {
				var shown = [ 0, count - 1, index, index - 1, index + 1 ], last = -1;
				nums.textContent = '';
				for ( var i = 0; i < count; i++ ) {
					if ( shown.indexOf( i ) < 0 ) { continue; }
					if ( i - last > 1 ) { nums.appendChild( document.createTextNode( '…' ) ); }
					var b = document.createElement( 'button' );
					b.type = 'button';
					b.textContent = fa( i + 1 );
					b.dataset.go = i;
					if ( i === index ) { b.setAttribute( 'aria-current', 'true' ); }
					nums.appendChild( b );
					last = i;
				}
			};
			var go = function ( i ) {
				index = ( i + count ) % count;
				slides.forEach( function ( s, n ) { s.classList.toggle( 'is-active', n === index ); } );
				pages();
				el.querySelector( '[data-step="-1"]' ).disabled = 0 === index;
				el.querySelector( '[data-step="1"]' ).disabled = count - 1 === index;
			};
			var stop = function () { clearInterval( timer ); };
			var play = function () {
				stop();
				var delay = +el.dataset.autoplay;
				if ( delay && ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
					timer = setInterval( function () { go( index + 1 ); }, delay * 1000 );
				}
			};

			el.addEventListener( 'click', function ( e ) {
				var button = e.target.closest( 'button' );
				if ( ! button ) { return; }
				go( button.dataset.step ? index + +button.dataset.step : +button.dataset.go );
				play();
			} );
			// Swipe on touch screens; in RTL the next slide comes from the left.
			var startX = null;
			el.addEventListener( 'touchstart', function ( e ) { startX = e.touches[ 0 ].clientX; stop(); }, { passive: true } );
			el.addEventListener( 'touchend', function ( e ) {
				var dx = null === startX ? 0 : e.changedTouches[ 0 ].clientX - startX;
				if ( Math.abs( dx ) > 40 ) { go( Math.min( count - 1, Math.max( 0, index + ( dx > 0 ? 1 : -1 ) ) ) ); }
				play();
			}, { passive: true } );
			el.addEventListener( 'mouseenter', stop );
			el.addEventListener( 'mouseleave', play );
			el.addEventListener( 'focusin', stop );
			el.addEventListener( 'focusout', play );
			go( 0 );
			play();
		},

		'.ms-coverage': function ( el ) {
			var regions = all( el, '.ms-map__region' ), tag = el.querySelector( '.ms-map__tag' ), tagText = tag.querySelector( 'text' );
			var stripes = all( el, '.ms-map__stripes' );
			var box = el.querySelector( '.ms-panel__hoods' ), list = box.querySelector( 'ul' );
			var select = function ( region ) {
				var d = region.dataset, covered = '1' === d.covered, hoods = JSON.parse( d.hoods || '[]' );
				regions.forEach( function ( r ) {
					r.classList.toggle( 'is-active', r === region );
					r.setAttribute( 'aria-pressed', r === region ? 'true' : 'false' );
				} );
				tag.style.transform = 'translate(' + d.x + 'px, ' + ( +d.y + 9 ) + 'px)';
				tagText.textContent = region.querySelector( 'text' ).textContent;
				tagText.classList.toggle( 'is-off', ! covered );
				stripes.forEach( function ( p ) { p.classList.toggle( 'is-active', p.getAttribute( 'data-for' ) === d.key ); } );
				el.querySelector( '[data-name]:not(g)' ).textContent = d.name;
				el.querySelector( '[data-status]' ).textContent = covered ? el.dataset.yes : el.dataset.no;
				el.querySelector( '.ms-panel__status' ).classList.toggle( 'is-off', ! covered );
				list.textContent = '';
				hoods.forEach( function ( name ) {
					var li = document.createElement( 'li' );
					li.textContent = name;
					list.appendChild( li );
				} );
				box.hidden = ! covered || ! hoods.length;
			};
			regions.forEach( function ( region ) {
				region.addEventListener( 'click', function () { select( region ); } );
				region.addEventListener( 'keydown', function ( e ) {
					if ( 'Enter' === e.key || ' ' === e.key ) { e.preventDefault(); select( region ); }
				} );
			} );
		}
	};

	var boot = function ( root ) {
		Object.keys( init ).forEach( function ( sel ) {
			all( root, sel ).forEach( function ( el ) {
				if ( el.dataset.msReady ) { return; }
				el.dataset.msReady = '1';
				init[ sel ]( el );
			} );
		} );
	};

	boot( document );

	// Elementor editor re-renders widgets; initialise them again.
	var hook = function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/widget', function ( $scope ) { boot( $scope[ 0 ] ); } );
	};
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hook();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hook );
	}
}() );
