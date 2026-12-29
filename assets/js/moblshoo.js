( function () {
	'use strict';

	var fa = function ( n ) {
		return String( n ).replace( /\d/g, function ( d ) { return '۰۱۲۳۴۵۶۷۸۹'[ d ]; } );
	};
	var all = function ( root, sel ) { return Array.prototype.slice.call( root.querySelectorAll( sel ) ); };

	var calm = function () { return matchMedia( '(prefers-reduced-motion: reduce)' ).matches; };
	/** Runs fn once when el is first scrolled into view. */
	var seen = function ( el, threshold, fn ) {
		if ( ! window.IntersectionObserver ) { return; }
		var io = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) { io.disconnect(); fn(); }
		}, { threshold: threshold } );
		io.observe( el );
	};

	var latin = function ( v ) {
		return String( v ).replace( /[۰-۹]/g, function ( d ) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf( d ); } );
	};
	/** Counts a formatted price up or down, keeping its digits and separator. */
	var countTo = function ( el, text ) {
		var number = function ( v ) { return parseInt( latin( v ).replace( /\D/g, '' ), 10 ); };
		var from = number( el.textContent ), to = number( text ), start = null;
		var separator = ( String( text ).match( /[,٬،]/ ) || [ '' ] )[ 0 ], persian = /[۰-۹]/.test( text );
		cancelAnimationFrame( el.msFrame );
		if ( calm() || isNaN( from ) || isNaN( to ) || ! /^[\d۰-۹,٬، ]+$/.test( text ) ) { el.textContent = text; return; }
		var step = function ( now ) {
			start = start || now;
			var t = Math.min( 1, ( now - start ) / 450 ), value = String( Math.round( ( from + ( to - from ) * ( 1 - Math.pow( 1 - t, 3 ) ) ) / 1000 ) * 1000 );
			value = value.replace( /\B(?=(\d{3})+$)/g, separator );
			el.textContent = t < 1 ? ( persian ? fa( value ) : value ) : text;
			if ( t < 1 ) { el.msFrame = requestAnimationFrame( step ); }
		};
		el.msFrame = requestAnimationFrame( step );
	};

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
			var art = el.querySelector( '.ms-hero__media img' );
			if ( art && matchMedia( '(hover: hover) and (min-width: 1025px)' ).matches && ! calm() ) {
				el.addEventListener( 'mousemove', function ( e ) {
					var box = el.getBoundingClientRect();
					art.style.translate = ( ( e.clientX - box.left ) / box.width - .5 ) * -18 + 'px ' + ( ( e.clientY - box.top ) / box.height - .5 ) * -10 + 'px';
				} );
				el.addEventListener( 'mouseleave', function () { art.style.translate = ''; } );
			}
			var tabs = all( el, '.ms-calc__tab' );
			tabs.forEach( function ( tab ) {
				tab.addEventListener( 'click', function () {
					tabs.forEach( function ( t ) {
						t.classList.toggle( 'is-active', t === tab );
						t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' );
					} );
					var d = tab.dataset, has = !! d.from;
					el.querySelector( '.ms-calc__caption' ).textContent = has ? d.caption : '';
					countTo( el.querySelector( '[data-from]:not(button)' ), d.from );
					countTo( el.querySelector( '[data-to]:not(button)' ), d.to );
					var price = el.querySelector( '.ms-calc__price' );
					price.classList.remove( 'is-new' );
					void price.offsetWidth;
					price.classList.add( 'is-new' );
					el.querySelector( '.ms-calc__range' ).hidden = ! has;
					el.querySelector( '.ms-calc__none' ).hidden = has;
				} );
			} );
		},

		'.ms-ba': function ( el ) {
			all( el, '.ms-ba__card' ).forEach( function ( card ) {
				var handle = card.querySelector( '.ms-ba__handle' );
				if ( ! handle ) { return; } // No "after" picture: nothing to compare.
				var buttons = all( card, '.ms-ba__btn' ), label = card.querySelector( '.ms-ba__label' );
				var bar = card.querySelector( '.ms-ba__bar' );
				var cut = 0, after = false, target = 0, frame = 0, last = 0, rest = 0, startX = null, moved = false, touched = false;
				// Hover guard: a short wait on entry, and a pause after the visitor chooses a side.
				var ready = false, entry = 0, locked = null;
				var set = function ( value ) {
					cut = Math.max( 0, Math.min( 100, value ) );
					card.style.setProperty( '--cut', cut + '%' );
					card.classList.toggle( 'is-edge', cut <= 0 || cut >= 100 );
					handle.setAttribute( 'aria-valuenow', Math.round( cut ) );
					// A small dead zone keeps the label from flickering around the middle.
					after = cut > 55 || ( after && cut >= 45 );
					var text = after ? card.dataset.after : card.dataset.before;
					if ( label.textContent !== text ) { label.textContent = text; }
					buttons.forEach( function ( b ) { b.disabled = ( 'after' === b.dataset.show ) ? cut >= 100 : cut <= 0; } );
				};
				// While the mouse leads, every frame eases the line towards it. CSS transitions are off,
				// because restarting one on each mouse move makes the line stutter.
				var stop = function () {
					cancelAnimationFrame( frame );
					frame = 0;
					card.classList.remove( 'is-live' );
				};
				var tick = function ( now ) {
					var k = 1 - Math.exp( -Math.min( 50, now - last ) / 70 );
					last = now;
					if ( Math.abs( target - cut ) < .15 ) {
						set( target );
						frame = 0;
						return;
					}
					set( cut + ( target - cut ) * k );
					frame = requestAnimationFrame( tick );
				};
				var glide = function ( to ) {
					target = Math.max( 0, Math.min( 100, to ) );
					if ( ! card.classList.contains( 'is-live' ) ) {
						// Start from where the line is on screen, even in the middle of a transition.
						var line = handle.getBoundingClientRect();
						cut = Math.max( 0, Math.min( 100, at( line.left + line.width / 2 ) ) );
						card.classList.add( 'is-live' );
						set( cut );
					}
					if ( ! frame ) {
						last = performance.now();
						frame = requestAnimationFrame( tick );
					}
				};
				var choose = function ( value, e ) {
					touched = true;
					rest = value;
					stop();
					locked = e && 'mouse' === e.pointerType || e && e.detail ? { x: e.clientX, y: e.clientY, until: Date.now() + 1500 } : null;
					set( value );
				};
				var at = function ( x ) {
					var box = card.getBoundingClientRect();
					return ( x - box.left ) / box.width * 100;
				};
				// A sample can start half open (label already on "after").
				after = !! card.dataset.initial;
				rest = Number( card.dataset.initial || 0 );
				set( rest );
				buttons.forEach( function ( b ) {
					b.addEventListener( 'click', function ( e ) { choose( 'after' === b.dataset.show ? 100 : 0, e ); } );
				} );
				card.addEventListener( 'pointerenter', function ( e ) {
					if ( 'mouse' !== e.pointerType ) { return; }
					clearTimeout( entry );
					entry = setTimeout( function () { ready = true; }, 140 );
				} );
				card.addEventListener( 'pointerleave', function ( e ) {
					if ( 'mouse' !== e.pointerType ) { return; }
					clearTimeout( entry );
					ready = false;
					locked = null;
					if ( card.classList.contains( 'is-live' ) ) { glide( rest ); }
				} );
				// A finger drags the line itself, so swiping the row of cards still works.
				card.addEventListener( 'pointerdown', function ( e ) {
					if ( 'mouse' === e.pointerType || ! e.target.closest( '.ms-ba__handle' ) ) { return; }
					e.preventDefault();
					stop();
					touched = true;
					startX = e.clientX;
					moved = false;
					card.setPointerCapture( e.pointerId );
				} );
				card.addEventListener( 'pointermove', function ( e ) {
					if ( 'mouse' === e.pointerType ) {
						// The buttons and the area just above them never move the line.
						if ( ! ready || e.clientY > bar.getBoundingClientRect().top - 28 ) { return; }
						if ( locked ) {
							if ( Date.now() < locked.until || Math.abs( e.clientX - locked.x ) + Math.abs( e.clientY - locked.y ) < 60 ) { return; }
							locked = null;
						}
						touched = true;
						glide( at( e.clientX ) );
						return;
					}
					if ( null === startX || ( ! moved && Math.abs( e.clientX - startX ) < 4 ) ) { return; }
					moved = true;
					card.classList.add( 'is-dragging' );
					set( at( e.clientX ) );
				} );
				var end = function () {
					if ( null !== startX && moved ) { rest = cut; }
					startX = null;
					card.classList.remove( 'is-dragging' );
				};
				card.addEventListener( 'pointerup', end );
				card.addEventListener( 'pointercancel', end );
				card.addEventListener( 'click', function ( e ) {
					if ( e.target.closest( '.ms-ba__bar' ) ) { return; }
					if ( moved ) { moved = false; return; }
					choose( rest > 50 ? 0 : 100, e );
				} );
				handle.addEventListener( 'keydown', function ( e ) {
					var step = { ArrowLeft: -10, ArrowRight: 10, Home: -100, End: 100 }[ e.key ];
					if ( step ) { e.preventDefault(); choose( Math.max( 0, Math.min( 100, cut + step ) ) ); }
				} );
				// One short peek the first time the card is seen, to show that it can be dragged.
				if ( card.dataset.initial ) { return; }
				seen( card, .6, function () {
					if ( calm() ) { return; }
					setTimeout( function () { if ( ! touched ) { set( 38 ); } }, 400 );
					setTimeout( function () { if ( ! touched ) { set( 0 ); } }, 1300 );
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
			// Words arrive one after another; they stay plain text for screen readers.
			slides.forEach( function ( slide ) {
				var quote = slide.querySelector( '.ms-t__quote' ), words = quote.textContent.trim().split( /\s+/ );
				quote.textContent = '';
				words.forEach( function ( word, n ) {
					var span = document.createElement( 'span' );
					span.textContent = word;
					span.style.setProperty( '--i', n );
					quote.appendChild( span );
					quote.appendChild( document.createTextNode( ' ' ) );
				} );
			} );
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
			var stop = function () { clearInterval( timer ); el.classList.remove( 'is-playing' ); };
			var play = function () {
				stop();
				var delay = +el.dataset.autoplay;
				if ( delay && ! calm() ) {
					el.style.setProperty( '--ms-delay', delay + 's' );
					void el.offsetWidth; // Restart the progress line.
					el.classList.add( 'is-playing' );
					timer = setInterval( function () { go( index + 1 ); }, delay * 1000 );
				}
			};

			el.addEventListener( 'click', function ( e ) {
				var button = e.target.closest( 'button' );
				if ( ! button ) { return; }
				go( button.dataset.step ? index + +button.dataset.step : +button.dataset.go );
				if ( timer ) { play(); }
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

		'.ms-faq': function ( el ) {
			var items = all( el, '.ms-faq__item' );
			var slide = function ( item, open ) {
				var from = item.offsetHeight;
				if ( item.msAnim ) { item.msAnim.cancel(); }
				item.classList.toggle( 'is-closing', ! open );
				if ( open ) { item.open = true; }
				var to = open ? item.offsetHeight : item.querySelector( 'summary' ).offsetHeight;
				item.style.overflow = 'hidden';
				item.msAnim = item.animate( { height: [ from + 'px', to + 'px' ] }, { duration: 320, easing: 'cubic-bezier(.3,.7,.2,1)' } );
				item.msAnim.onfinish = function () {
					item.open = open;
					item.style.overflow = '';
					item.classList.remove( 'is-closing' );
					item.msAnim = null;
				};
			};
			items.forEach( function ( item ) {
				item.removeAttribute( 'name' ); // Closing the others is animated here instead.
				item.querySelector( 'summary' ).addEventListener( 'click', function ( e ) {
					if ( calm() || ! item.animate ) {
						items.forEach( function ( other ) { if ( other !== item ) { other.open = false; } } );
						return;
					}
					e.preventDefault();
					var open = ! item.open || item.classList.contains( 'is-closing' );
					if ( open ) { items.forEach( function ( other ) { if ( other !== item && other.open ) { slide( other, false ); } } ); }
					slide( item, open );
				} );
			} );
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

	// Soft light that follows the pointer over cards.
	if ( matchMedia( '(hover: hover)' ).matches ) {
		document.addEventListener( 'pointermove', function ( e ) {
			var card = e.target.closest && e.target.closest( '.ms-feature, .ms-service, .ms-brand' );
			if ( ! card ) { return; }
			var box = card.getBoundingClientRect();
			card.style.setProperty( '--mx', e.clientX - box.left + 'px' );
			card.style.setProperty( '--my', e.clientY - box.top + 'px' );
		}, { passive: true } );
	}

	// Sections below the fold rise into place as they are reached. Without JS nothing is hidden.
	var REVEAL = '.ms-head, .ms-feature, .ms-ba, .ms-services > li, .ms-flip, .ms-t, .ms-brands > li, .ms-map, .ms-panel, .ms-faq__item, .ms-cta, .ms-footer__cols > *, .ms-footer__about, .ms-order, .ms-fx-rise, .ms-table tbody tr';
	var observer = window.IntersectionObserver && new IntersectionObserver( function ( entries ) {
		var order = 0;
		entries.forEach( function ( entry ) {
			if ( ! entry.isIntersecting ) { return; }
			var el = entry.target;
			observer.unobserve( el );
			el.style.animationDelay = Math.min( order++, 6 ) * 80 + 'ms';
			el.classList.add( 'ms-rv-in' );
			el.addEventListener( 'animationend', function done( e ) {
				if ( e.target !== el ) { return; }
				el.removeEventListener( 'animationend', done );
				el.classList.remove( 'ms-rv', 'ms-rv-in' );
				el.style.animationDelay = '';
			} );
		} );
	}, { rootMargin: '0px 0px -8% 0px' } );
	var reveal = function ( root ) {
		if ( ! observer || calm() || document.body.classList.contains( 'elementor-editor-active' ) ) { return; }
		all( root, REVEAL ).forEach( function ( el ) {
			if ( el.getBoundingClientRect().top < window.innerHeight ) { return; }
			el.classList.add( 'ms-rv' );
			observer.observe( el );
		} );
	};

	// Neighbourhood tabs: all panels are in the page, one is shown.
	init[ '.ms-areas' ] = function ( el ) {
		var tabs = all( el, '[role="tab"]' ), panels = all( el, '[role="tabpanel"]' );
		var show = function ( index, focus ) {
			tabs.forEach( function ( tab, i ) { tab.setAttribute( 'aria-selected', i === index ); tab.tabIndex = i === index ? 0 : -1; } );
			panels.forEach( function ( panel, i ) { panel.hidden = i !== index; } );
			if ( focus ) { tabs[ index ].focus(); }
		};
		tabs.forEach( function ( tab, i ) {
			tab.addEventListener( 'click', function () { show( i ); } );
			tab.addEventListener( 'keydown', function ( e ) {
				var step = { ArrowLeft: 1, ArrowRight: -1 }[ e.key ];
				if ( step ) { e.preventDefault(); show( ( i + step + tabs.length ) % tabs.length, true ); }
			} );
		} );
		if ( tabs.length ) { show( 0 ); }
	};

	var editing = function () { return document.body.classList.contains( 'elementor-editor-active' ); };

	// Sample carousel: the side button moves the first card to the end; the others slide into place.
	init[ '.ms-ba__next' ] = function ( button ) {
		var el = button.parentNode, busy = false;
		button.addEventListener( 'click', function () {
			var cards = all( el, '.ms-ba__card' );
			if ( busy || cards.length < 2 ) { return; }
			var from = cards.map( function ( c ) { return c.getBoundingClientRect().left; } );
			el.insertBefore( cards[ 0 ], button );
			if ( calm() || ! el.animate ) { return; }
			busy = true;
			cards.forEach( function ( card, i ) {
				var dx = from[ i ] - card.getBoundingClientRect().left;
				card.animate( i ? [ { transform: 'translateX(' + dx + 'px)' }, { transform: 'none' } ] : [ { opacity: 0, transform: 'scale(.85)' }, { opacity: 1, transform: 'none' } ], { duration: 650, easing: 'cubic-bezier(.2,.7,.2,1)' } ).onfinish = function () { busy = false; };
			} );
		} );
	};

	// A soft light that follows the pointer.
	var spot = function ( el ) {
		el.addEventListener( 'pointermove', function ( e ) {
			var card = e.target.closest( '.ms-feature, .ms-areas__card' ) || el;
			var box = card.getBoundingClientRect();
			card.style.setProperty( '--mx', e.clientX - box.left + 'px' );
			card.style.setProperty( '--my', e.clientY - box.top + 'px' );
		} );
	};
	init[ '.ms-features--tile' ] = spot;
	init[ '.ms-areas__panel' ] = spot;
	init[ '.ms-fx-spot' ] = spot;

	// Prices run up from zero when first seen.
	init[ '.ms-fx-count' ] = function ( el ) {
		var text = el.textContent.trim(), to = parseInt( latin( text ).replace( /\D/g, '' ), 10 );
		if ( calm() || editing() || ! to ) { return; }
		seen( el, 0.6, function () {
			var start = null;
			var step = function ( now ) {
				start = start || now;
				var t = Math.min( 1, ( now - start ) / 1400 );
				var value = String( Math.round( to * ( 1 - Math.pow( 1 - t, 3 ) ) / 10000 ) * 10000 ).replace( /\B(?=(\d{3})+$)/g, ',' );
				el.textContent = t < 1 ? fa( value ) : text;
				if ( t < 1 ) { requestAnimationFrame( step ); }
			};
			requestAnimationFrame( step );
		} );
	};

	// A sample without its "after" picture yet: the arrow answers with a small shake.
	init[ '.ms-ba__bar--soon' ] = function ( bar ) {
		var button = bar.querySelector( '[data-show="after"]' );
		button.addEventListener( 'click', function () {
			if ( calm() || ! bar.animate ) { return; }
			bar.animate( [ { marginLeft: 0 }, { marginLeft: '-7px' }, { marginLeft: '6px' }, { marginLeft: '-3px' }, { marginLeft: 0 } ], 380 );
		} );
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
	reveal( document );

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

/* Phones: the long texts under a price table open one at a time. */
( function () {
	'use strict';
	var run = function () {
		if ( ! window.matchMedia( '(max-width:767px)' ).matches || document.body.classList.contains( 'elementor-editor-active' ) ) { return; }
		Array.prototype.forEach.call( document.querySelectorAll( '.ms-fx-glow + .e-con > .e-con' ), function ( item, i ) {
			var head = item.querySelector( 'h3' );
			if ( ! head || item.classList.contains( 'ms-acc' ) ) { return; }
			var set = function ( open ) { item.classList.toggle( 'is-open', open ); head.setAttribute( 'aria-expanded', open ? 'true' : 'false' ); };
			var toggle = function () { set( ! item.classList.contains( 'is-open' ) ); };
			item.classList.add( 'ms-acc' );
			head.setAttribute( 'role', 'button' );
			head.tabIndex = 0;
			head.addEventListener( 'click', toggle );
			head.addEventListener( 'keydown', function ( e ) { if ( 'Enter' === e.key || ' ' === e.key ) { e.preventDefault(); toggle(); } } );
			set( 0 === i );
		} );
	};
	if ( 'loading' === document.readyState ) { document.addEventListener( 'DOMContentLoaded', run ); } else { run(); }
}() );
