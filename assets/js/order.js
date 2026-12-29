( function () {
	'use strict';

	var SERVICES = { sofa: 'مبل و کاناپه', chair: 'صندلی', carpet: 'فرش', moquette: 'موکت' };
	var DEVICES = { karcher: [ 'کارچر آلمان', 'دستگاه صنعتی آلمانی' ], irani: [ 'دستگاه ایرانی', 'اقتصادی‌تر' ] };
	var STEPS = [ [ 'انتخاب خدمات', 'list' ], [ 'اطلاعات و آدرس', 'pin' ], [ 'تایید شماره', 'phone' ], [ 'ثبت نهایی', 'clip' ] ];
	var IC = {
		list: '<path d="M3 6l2 2 3-3M3 14l2 2 3-3M12 7h9M12 15h9"/>',
		pin: '<path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		phone: '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18.5h2"/>',
		clip: '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/>',
		ok: '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/>',
		check: '<path d="M5 12.5l4.5 4.5L19 7"/>',
		sofa: '<path d="M5 11V8a2 2 0 012-2h10a2 2 0 012 2v3M3 13a2 2 0 014 0v2h10v-2a2 2 0 014 0v4H3z"/>',
		chair: '<path d="M7 4h10v8H7zM5 12h14v4H5zM7 16v4M17 16v4"/>',
		carpet: '<path d="M6 5h12a2 2 0 010 4H6a1.5 1.5 0 010-4zM6 9v8a2 2 0 002 2h10"/>',
		moquette: '<rect x="4" y="4" width="16" height="16" rx="1"/><path d="M4 12h16M12 4v16M8 4v16M16 4v16"/>',
		chev: '<path d="M15 5l-7 7 7 7"/>',
		edit: '<path d="M4 20l1-4L16 5l3 3L8 19z"/>'
	};
	var ic = function ( k ) { return '<svg viewBox="0 0 24 24" aria-hidden="true">' + IC[ k ] + '</svg>'; };
	var fa = function ( v ) { return String( v ).replace( /\d/g, function ( d ) { return '۰۱۲۳۴۵۶۷۸۹'[ d ]; } ); };
	var en = function ( v ) {
		return String( v ).replace( /[۰-۹]/g, function ( d ) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf( d ); } )
			.replace( /[٠-٩]/g, function ( d ) { return '٠١٢٣٤٥٦٧٨٩'.indexOf( d ); } ).replace( /٫/g, '.' );
	};
	var esc = function ( v ) {
		return String( v ).replace( /[&<>"']/g, function ( c ) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ]; } );
	};
	var money = function ( n ) { return fa( n.toLocaleString( 'en-US' ) ) + ' تومان'; };

	function form( root ) {
		var C = JSON.parse( root.dataset.config ), P = C.prices;
		var stepsBox = root.querySelector( '.o-steps' ), view = root.querySelector( '.o-inner' );
		var S = { step: 0, sub: 0, services: [], device: '', seats: 5, cushion: false, cn: 0, chairs: 2, carpet: 6, moquette: 10, name: '', phone: '', address: '', offset: '', time: '', website: '', code: '', token: '', timer: 60, busy: false, error: '', done: null };
		// A service can be preselected by the link that led here (?service=chair).
		var wanted = new URLSearchParams( location.search ).get( 'service' );
		var preset = SERVICES.hasOwnProperty( wanted ) ? [ wanted ] : ( C.boxed ? [ 'sofa' ] : [] );
		S.services = preset.slice();
		var tick = null, overlay = null, screen = '', shownTotal = 0, checked = '';

		var dayName = new Intl.DateTimeFormat( 'fa-IR-u-ca-persian', { weekday: 'long', month: 'long', day: 'numeric' } );
		var days = [];
		for ( var i = 1; i <= C.days; i++ ) {
			var date = new Date();
			date.setDate( date.getDate() + i );
			days.push( dayName.format( date ) );
		}
		var day = function () { return days[ S.offset - 1 ] || ''; };
		var has = function ( k ) { return S.services.indexOf( k ) >= 0; };
		var needDevice = function () { return S.services.some( function ( k ) { return 'moquette' !== k; } ); };
		var price = function ( k ) { return P[ k + '_' + ( S.device || 'irani' ) ]; };
		var needCushion = function () { return has( 'sofa' ) && S.cushion && S.cn < 1; };

		// Same rules as Moblshoo_Orders::quote(), which is what gets stored.
		function lines() {
			var o = [];
			if ( has( 'sofa' ) ) {
				o.push( [ 'مبل و کاناپه (' + fa( S.seats ) + ' نفره)', S.seats * price( 'sofa' ) ] );
				if ( S.cushion && S.cn > 0 ) { o.push( [ fa( S.cn ) + ' عدد شست‌وشوی تشک و کوسن', S.cn * price( 'cushion' ) ] ); }
			}
			if ( has( 'chair' ) ) { o.push( [ 'صندلی (' + fa( S.chairs ) + ' نفره)', S.chairs * price( 'chair' ) ] ); }
			if ( has( 'carpet' ) ) { o.push( [ 'فرش (' + fa( S.carpet ) + ' متر)', Math.round( S.carpet * price( 'carpet' ) ) ] ); }
			if ( has( 'moquette' ) ) { o.push( [ 'موکت (' + fa( S.moquette ) + ' متر)', Math.round( S.moquette * P.moquette ) ] ); }
			return o;
		}
		var total = function () { return lines().reduce( function ( a, l ) { return a + l[ 1 ]; }, 0 ); };

		var button = function ( act, attrs, cls, body ) {
			return '<button type="button" class="' + cls + '" data-a="' + act + '" ' + attrs + '>' + body + '</button>';
		};
		var stepper = function ( key ) {
			return '<div class="o-stp">' + button( 'inc', 'data-k="' + key + '" data-d="1" aria-label="افزایش"', '', '+' ) + '<output>' + fa( S[ key ] ) + '</output>' + button( 'inc', 'data-k="' + key + '" data-d="-1" aria-label="کاهش"', '', '−' ) + '</div>';
		};
		var chips = function ( key, list, unit ) {
			return '<div class="o-chips">' + list.map( function ( n ) { return button( 'set', 'data-k="' + key + '" data-n="' + n + '"', 'o-chip' + ( S[ key ] === n ? ' o-sel' : '' ), fa( n ) + ' ' + unit ); } ).join( '' ) + '</div>';
		};
		var nav = function ( back, label, act, disabled ) {
			return '<div class="o-nav">' + ( back ? button( 'back', '', '', 'بازگشت' ) : '' ) + button( act, disabled || S.busy ? 'disabled' : '', 'o-go', ( S.busy ? 'لطفاً صبر کنید<i class="o-spin"></i>' : label + ic( 'chev' ) ) ) + '</div>';
		};
		var error = function () { return '<div class="o-err" role="alert">' + esc( S.error ) + '</div>'; };
		var cardHead = function ( key, amount, unit ) {
			return '<div class="o-hd"><b>' + ic( key ) + SERVICES[ key ] + '</b><span>' + money( amount ) + ' / ' + unit + '</span></div>';
		};
		var meters = function ( key, label ) {
			return '<div class="o-row">' + label + '<input class="o-num-in" inputmode="decimal" data-m="' + key + '" value="' + fa( S[ key ] ) + '" aria-label="' + label + '"></div>';
		};

		function summary() {
			var row = function ( label, value, cls ) { return '<div class="' + ( cls || '' ) + '"><span>' + label + '</span><b>' + value + '</b></div>'; };
			return '<div class="o-sum">' +
				row( 'نوع خدمات :', S.services.map( function ( k ) { return SERVICES[ k ]; } ).join( '، ' ) ) +
				( needDevice() ? row( 'دستگاه انتخابی :', DEVICES[ S.device ][ 0 ] ) : '' ) +
				row( 'جزئیات و قیمت :', lines().map( function ( l ) { return l[ 0 ] + '<small>' + money( l[ 1 ] ) + '</small>'; } ).join( '' ) ) +
				row( 'تاریخ و ساعت مراجعه :', esc( day() + ' | ' + S.time ) ) +
				row( 'نام و نام خانوادگی :', esc( S.name ) ) +
				row( 'شماره تماس :', fa( S.phone ) ) +
				row( 'آدرس :', esc( S.address ) ) +
				row( 'جمع کل :', money( S.done ? S.done.total : total() ), 'o-tot' ) + '</div>';
		}

		var timerHtml = function () {
			return S.timer > 0 ? '<b>' + fa( '0' + Math.floor( S.timer / 60 ) + ':' + String( S.timer % 60 ).padStart( 2, '0' ) ) + '</b> تا دریافت مجدد کد' : button( 'resend', '', '', 'ارسال مجدد کد' );
		};

		function html() {
			if ( S.done ) {
				return '<div class="o-done"><i>' + ic( 'check' ) + '</i><h3 style="margin-bottom:8px">سفارش شما با شماره ' + fa( S.done.code ) + ' ثبت شد</h3><p class="o-sub" style="margin:0 0 28px">کارشناسان ما برای هماهنگی با شماره ' + fa( S.phone ) + ' تماس می‌گیرند.</p></div>' + summary() +
					'<div class="o-nav">' + button( 'invoice', '', 'o-go', ic( 'clip' ) + 'دریافت فاکتور' ) + button( 'reset', '', '', 'ثبت سفارش جدید' ) + '</div>';
			}
			if ( 0 === S.step && 0 === S.sub ) {
				return '<h3>به چه تعداد خدماتی نیاز دارید ؟</h3><div class="o-grid">' + Object.keys( SERVICES ).map( function ( k ) {
					return button( 'svc', 'data-k="' + k + '" aria-pressed="' + has( k ) + '"', 'o-opt o-svc' + ( has( k ) ? ' o-sel' : '' ), ( C.icons ? C.icons[ k ] : ic( k ) ) + SERVICES[ k ] );
				} ).join( '' ) + '</div>' + nav( false, C.boxed ? 'ثبت و تکمیل اطلاعات' : 'ادامه', 'next', ! S.services.length );
			}
			if ( 0 === S.step && 1 === S.sub ) {
				return '<h3>شست‌وشو با چه دستگاهی انجام شود ؟</h3><div class="o-grid o-two">' + Object.keys( DEVICES ).map( function ( k ) {
					return button( 'dev', 'data-k="' + k + '" aria-pressed="' + ( S.device === k ) + '"', 'o-opt o-tall' + ( S.device === k ? ' o-sel' : '' ), '<span>' + DEVICES[ k ][ 0 ] + '<small>' + DEVICES[ k ][ 1 ] + '</small></span>' );
				} ).join( '' ) + '</div>' + nav( true, 'ادامه', 'next', ! S.device );
			}
			if ( 0 === S.step ) {
				var h = '<h3>تعداد و متراژ را مشخص کنید</h3>';
				if ( has( 'sofa' ) ) {
					h += '<div class="o-card">' + cardHead( 'sofa', price( 'sofa' ), 'هر نفر' ) + '<div class="o-row">تعداد نفرات مبلمان ' + stepper( 'seats' ) + '</div>' + chips( 'seats', [ 3, 5, 7, 9, 11 ], 'نفره' ) +
						'<div class="o-extra"><label><input type="checkbox" data-a="cushion" ' + ( S.cushion ? 'checked' : '' ) + '>مبلمان من تشک و کوسن هم دارد، شست‌وشو شود</label><span>' + money( price( 'cushion' ) ) + ' / هر دست</span></div>' +
						( S.cushion ? '<div class="o-row" style="margin-top:14px"><span>تعداد تشک و کوسن (انتخاب الزامی)</span>' + stepper( 'cn' ) + '</div>' + chips( 'cn', [ 1, 2, 3, 4, 5, 6 ], 'عدد' ) : '' ) + '</div>';
				}
				if ( has( 'chair' ) ) { h += '<div class="o-card">' + cardHead( 'chair', price( 'chair' ), 'هر عدد' ) + '<div class="o-row">تعداد نفرات ' + stepper( 'chairs' ) + '</div>' + chips( 'chairs', [ 2, 4, 6, 8, 10, 12 ], 'نفره' ) + '</div>'; }
				if ( has( 'carpet' ) ) { h += '<div class="o-card">' + cardHead( 'carpet', price( 'carpet' ), 'هر متر' ) + meters( 'carpet', 'متراژ فرش (متر مربع)' ) + '</div>'; }
				if ( has( 'moquette' ) ) { h += '<div class="o-card">' + cardHead( 'moquette', P.moquette, 'هر متر' ) + meters( 'moquette', 'متراژ موکت (متر مربع)' ) + '</div>'; }
				return h + '<div class="o-total">جمع کل : <b class="o-tot-live">' + money( total() ) + '</b></div>' +
					( needCushion() ? '<div class="o-err">لطفاً تعداد تشک و کوسن را انتخاب کنید.</div>' : '' ) + nav( true, 'ثبت و تکمیل اطلاعات', 'next', needCushion() );
			}
			if ( 1 === S.step ) {
				var option = function ( value, label, selected ) { return '<option value="' + esc( value ) + '"' + ( selected ? ' selected' : '' ) + '>' + esc( label ) + '</option>'; };
				return '<h3>اطلاعات تماس و موقعیت مکانی خود را وارد کنید</h3><div class="o-form">' +
					'<input class="o-f" data-f="name" placeholder="نام و نام خانوادگی *" aria-label="نام و نام خانوادگی" value="' + esc( S.name ) + '" autocomplete="name">' +
					'<input class="o-f" data-f="phone" type="tel" inputmode="numeric" maxlength="11" placeholder="شماره تماس *" aria-label="شماره تماس" value="' + fa( S.phone ) + '" autocomplete="tel">' +
					'<div class="o-dt"><select class="o-f" required data-f="offset" aria-label="تاریخ"><option value="" disabled hidden' + ( S.offset ? '' : ' selected' ) + '>تاریخ *</option>' + days.map( function ( d, n ) { return option( n + 1, d, +S.offset === n + 1 ); } ).join( '' ) + '</select>' +
					'<select class="o-f" required data-f="time" aria-label="ساعت"><option value="" disabled hidden' + ( S.time ? '' : ' selected' ) + '>ساعت *</option>' + C.slots.map( function ( t ) { return option( t, t, S.time === t ); } ).join( '' ) + '</select></div>' +
					'<input class="o-f o-full" data-f="address" placeholder="آدرس کامل خود را بنویسید *" aria-label="آدرس" value="' + esc( S.address ) + '" autocomplete="street-address">' +
					'<label class="o-hp" aria-hidden="true">وب‌سایت<input data-f="website" tabindex="-1" autocomplete="off"></label></div>' + error() + nav( true, 'ارسال کد تایید', 'send' );
			}
			if ( 2 === S.step ) {
				return '<h3>تایید شماره موبایل</h3><p class="o-sub">کد ارسال شده به شماره <b>' + fa( S.phone ) + '</b>' + button( 'back', 'aria-label="ویرایش شماره"', '', ic( 'edit' ) ) + ' را در زیر وارد کنید</p>' +
					'<div class="o-otp">' + [ 0, 1, 2, 3, 4 ].map( function ( n ) { return '<input maxlength="5" inputmode="numeric" autocomplete="' + ( n ? 'off' : 'one-time-code' ) + '" data-i="' + n + '" value="' + ( S.code[ n ] ? fa( S.code[ n ] ) : '' ) + '" aria-label="رقم ' + fa( n + 1 ) + '">'; } ).join( '' ) + '</div>' +
					'<p class="o-timer">' + timerHtml() + '</p>' + ( C.sms ? '' : '<p class="o-timer">نسخه آزمایشی: پیامکی ارسال نمی‌شود و هر کد ۵ رقمی پذیرفته می‌شود.</p>' ) + error() + nav( true, 'تایید کد و ادامه', 'verify' );
			}
			return '<h3>اطلاعات را بررسی و ثبت نهایی را انجام دهید</h3>' + summary() + error() + nav( true, 'ثبت نهایی', 'submit' );
		}

		// The step headers are built once so that their progress lines can move smoothly.
		stepsBox.innerHTML = STEPS.map( function ( s, n ) {
			return '<div class="o-st"><div class="o-num">' + fa( n + 1 ) + '</div><div class="o-lb"><span class="o-mark"></span><span>' + ( 0 === n ? '۱ . ' : '' ) + s[ 0 ] + '</span></div><div class="o-bar"><i></i></div></div>';
		} ).join( '' );

		/** Makes the children of `from` match those of `to`, keeping the elements that stay. */
		function morph( from, to ) {
			var old = Array.prototype.slice.call( from.childNodes ), fresh = Array.prototype.slice.call( to.childNodes );
			fresh.forEach( function ( b, n ) {
				var a = old[ n ];
				if ( ! a ) { from.appendChild( b ); return; }
				if ( a.nodeName !== b.nodeName ) { from.replaceChild( b, a ); return; }
				if ( 1 !== a.nodeType ) { if ( a.nodeValue !== b.nodeValue ) { a.nodeValue = b.nodeValue; } return; }
				Array.prototype.slice.call( a.attributes ).forEach( function ( at ) { if ( ! b.hasAttribute( at.name ) ) { a.removeAttribute( at.name ); } } );
				Array.prototype.slice.call( b.attributes ).forEach( function ( at ) { if ( a.getAttribute( at.name ) !== at.value ) { a.setAttribute( at.name, at.value ); } } );
				if ( 'INPUT' === a.nodeName ) {
					a.checked = b.hasAttribute( 'checked' );
					if ( 'checkbox' !== a.type ) { a.value = b.getAttribute( 'value' ) || ''; }
				}
				if ( a.classList.contains( 'o-tot-live' ) ) { return; } // countTotal() owns this text.
				morph( a, b );
			} );
			old.slice( fresh.length ).forEach( function ( a ) { from.removeChild( a ); } );
		}

		function countTotal() {
			var el = view.querySelector( '.o-tot-live' );
			if ( ! el ) { return; }
			var from = shownTotal || total(), to = total(), start = null;
			shownTotal = to;
			if ( from === to || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) { el.textContent = money( to ); return; }
			var step = function ( now ) {
				start = start || now;
				var t = Math.min( 1, ( now - start ) / 400 );
				el.textContent = money( Math.round( ( from + ( to - from ) * ( 1 - Math.pow( 1 - t, 3 ) ) ) / 1000 ) * 1000 );
				if ( t < 1 && el.isConnected ) { requestAnimationFrame( step ); } else { el.textContent = money( to ); }
			};
			requestAnimationFrame( step );
		}

		function render() {
			Array.prototype.forEach.call( stepsBox.children, function ( box, n ) {
				var done = !! S.done || n < S.step, on = ! S.done && n === S.step;
				box.className = 'o-st' + ( on ? ' o-on' : '' ) + ( done ? ' o-dn' : '' );
				var mark = box.querySelector( '.o-mark' ), name = done ? 'ok' : STEPS[ n ][ 1 ];
				if ( mark.dataset.icon !== name ) { mark.dataset.icon = name; mark.innerHTML = ic( name ); }
				box.querySelector( '.o-bar i' ).style.width = ( done ? 100 : on ? ( 0 === n ? ( S.sub + 1 ) * 33.3 : 55 ) : 0 ) + '%';
			} );
			// Keep the keyboard focus on the same control when a screen is redrawn.
			var active = view.contains( document.activeElement ) ? document.activeElement.dataset : null;
			var key = [ S.step, S.sub, !! S.done ].join( '.' ), changed = key !== screen;
			screen = key;
			view.classList.remove( 'ms-enter' );
			if ( changed ) {
				view.innerHTML = html();
				void view.offsetWidth;
				view.classList.add( 'ms-enter' );
			} else {
				var next = view.cloneNode( false );
				next.innerHTML = html();
				morph( view, next );
			}
			if ( ! changed && active && active.a && ! view.contains( document.activeElement ) ) {
				var same = view.querySelector( '[data-a="' + active.a + '"]' + [ 'k', 'n', 'd' ].map( function ( k ) { return active[ k ] ? '[data-' + k + '="' + active[ k ] + '"]' : ''; } ).join( '' ) );
				if ( same ) { same.focus( { preventScroll: true } ); }
			}
			countTotal();
		}

		function stopTimer() { clearInterval( tick ); tick = null; }
		function startTimer() {
			stopTimer();
			S.timer = 60;
			tick = setInterval( function () {
				S.timer = Math.max( 0, S.timer - 1 );
				var el = view.querySelector( '.o-timer' );
				if ( el && 2 === S.step ) { el.innerHTML = timerHtml(); }
				if ( ! S.timer ) { stopTimer(); }
			}, 1000 );
		}

		function reveal() {
			if ( root.getBoundingClientRect().top < 0 ) { root.scrollIntoView( { behavior: 'smooth' } ); }
		}
		function go( step, sub ) {
			S.step = step;
			S.sub = sub || 0;
			S.error = '';
			if ( 2 !== step ) { stopTimer(); }
			render();
			reveal();
			var first = 2 === step && view.querySelector( '.o-otp input' );
			if ( first ) { first.focus( { preventScroll: true } ); }
		}
		function fail( message ) {
			S.error = message;
			render();
			var box = view.querySelector( '.o-err' );
			if ( box ) { box.classList.add( 'o-shake' ); }
		}

		function api( route, body, done ) {
			if ( S.busy ) { return; }
			S.busy = true;
			S.error = '';
			render();
			fetch( C.api + route, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify( body ) } )
				.then( function ( r ) { return r.json().then( function ( j ) { if ( ! r.ok ) { throw new Error( 'moblshoo' === j.code ? j.message : '' ); } return j; } ); } )
				.then( function ( j ) { S.busy = false; done( j ); } )
				.catch( function ( e ) {
					S.busy = false;
					if ( 'verify' === route ) { S.code = ''; }
					fail( /[آ-ی]/.test( e.message ) ? e.message : 'ارتباط برقرار نشد. دوباره تلاش کنید.' );
					var first = 'verify' === route && view.querySelector( '.o-otp input' );
					if ( first ) { first.focus( { preventScroll: true } ); }
				} );
		}
		function sendCode() {
			api( 'otp', { phone: S.phone }, function () { S.code = ''; S.token = ''; startTimer(); go( 2 ); } );
		}

		function closeInvoice() {
			if ( overlay ) { overlay.remove(); overlay = null; }
			document.body.classList.remove( 'ms-printing' );
		}
		// Invoice body, worded and grouped like the client's HTML form.
		function invoiceRows() {
			var box = '<div class="o-sum" style="padding:16px 0;gap:12px;background:none;border-top:1px solid var(--line)">';
			var row = function ( label, value ) { return '<div><span>' + label + '</span><b>' + value + '</b></div>'; };
			return box + row( 'مشتری', esc( S.name ) ) + row( 'شماره تماس', fa( S.phone ) ) + row( 'آدرس', esc( S.address ) ) +
				row( 'زمان مراجعه', esc( day() + ' | ' + S.time ) ) + ( needDevice() ? row( 'دستگاه', DEVICES[ S.device ][ 0 ] ) : '' ) + '</div>' +
				box + lines().map( function ( l ) { return row( '<span style="color:var(--ink)">' + l[ 0 ] + '</span>', money( l[ 1 ] ) ); } ).join( '' ) +
				'<div class="o-tot"><span>جمع کل</span><b>' + money( S.done.total ) + '</b></div></div>';
		}
		function invoice() {
			closeInvoice();
			var today = new Intl.DateTimeFormat( 'fa-IR-u-ca-persian', { year: 'numeric', month: 'long', day: 'numeric' } ).format( new Date() );
			overlay = document.createElement( 'div' );
			overlay.className = 'ms ms-order ms-inv';
			overlay.dir = 'rtl';
			overlay.innerHTML = '<div class="o-ovc" role="dialog" aria-label="فاکتور"><h3 style="margin-bottom:4px">فاکتور سفارش</h3><p class="o-sub" style="margin:0 0 20px">شماره: ' + fa( S.done.code ) + ' · تاریخ: ' + today + '</p>' + invoiceRows() +
				'<div class="o-nav" style="margin-top:20px">' + button( 'print', '', 'o-go', 'چاپ / ذخیره PDF' ) + button( 'close', '', '', 'بستن' ) + '</div></div>';
			overlay.addEventListener( 'click', function ( e ) {
				var el = e.target.closest( '[data-a]' );
				if ( el && 'print' === el.dataset.a ) { document.body.classList.add( 'ms-printing' ); window.print(); }
				if ( e.target === overlay || ( el && 'close' === el.dataset.a ) ) { closeInvoice(); }
			} );
			document.body.appendChild( overlay );
		}

		var actions = {
			svc: function ( d ) { S.services = has( d.k ) ? S.services.filter( function ( k ) { return k !== d.k; } ) : Object.keys( SERVICES ).filter( function ( k ) { return k === d.k || has( k ); } ); render(); },
			dev: function ( d ) { S.device = d.k; render(); },
			set: function ( d ) { S[ d.k ] = +d.n; render(); },
			inc: function ( d ) { S[ d.k ] = Math.min( 'seats' === d.k || 'cn' === d.k ? 100 : 500, Math.max( 'cn' === d.k ? 0 : 1, S[ d.k ] + +d.d ) ); render(); },
			cushion: function ( d, el ) { S.cushion = el.checked; if ( ! el.checked ) { S.cn = 0; } render(); },
			next: function () {
				if ( 0 === S.step && 0 === S.sub && ! needDevice() ) { go( 0, 2 ); } else if ( 0 === S.step && S.sub < 2 ) { go( 0, S.sub + 1 ); } else { go( S.step + 1 ); }
			},
			back: function () {
				if ( 0 === S.step ) { go( 0, 2 === S.sub && ! needDevice() ? 0 : Math.max( 0, S.sub - 1 ) ); } else if ( 1 === S.step ) { go( 0, 2 ); } else { go( 3 === S.step && checked ? 1 : S.step - 1 ); }
			},
			send: function () {
				if ( ! S.name.trim() || ! S.address.trim() || ! S.offset || ! S.time ) { return fail( 'لطفا همه فیلدهای ستاره‌دار را پر کنید.' ); }
				if ( ! /^09\d{9}$/.test( S.phone ) ) { return fail( 'شماره موبایل باید ۱۱ رقم و با ۰۹ شروع شود.' ); }
				if ( checked === S.phone ) { return go( 3 ); } // This number was already confirmed.
				sendCode();
			},
			resend: sendCode,
			verify: function () {
				if ( S.code.length < 5 ) { return fail( 'کد ۵ رقمی را کامل وارد کنید.' ); }
				api( 'verify', { phone: S.phone, code: S.code }, function ( j ) { S.token = j.token; checked = S.phone; go( 3 ); } );
			},
			submit: function () {
				var body = { post: C.post, widget: C.widget, day: day() };
				[ 'services', 'device', 'seats', 'cushion', 'cn', 'chairs', 'carpet', 'moquette', 'name', 'phone', 'address', 'offset', 'time', 'website', 'token' ].forEach( function ( k ) { body[ k ] = S[ k ]; } );
				api( 'order', body, function ( j ) { S.done = j; checked = ''; render(); reveal(); } );
			},
			invoice: invoice,
			reset: function () {
				closeInvoice();
				Object.assign( S, { step: 0, sub: 0, services: preset.slice(), device: '', cushion: false, cn: 0, code: '', token: '', done: null, error: '' } );
				render();
				reveal();
			}
		};

		root.addEventListener( 'click', function ( e ) {
			var el = e.target.closest( '[data-a]' );
			if ( el && ! el.disabled && actions[ el.dataset.a ] ) { actions[ el.dataset.a ]( el.dataset, el ); }
		} );
		root.addEventListener( 'input', function ( e ) {
			var t = e.target, d = t.dataset;
			if ( d.f ) {
				var v = t.value;
				if ( 'phone' === d.f ) { v = en( v ).replace( /\D/g, '' ); t.value = fa( v ); }
				S[ d.f ] = v;
			} else if ( d.m ) {
				var n = parseFloat( en( t.value ) );
				S[ d.m ] = isNaN( n ) || n < 1 ? 1 : Math.min( 10000, Math.round( n * 10 ) / 10 );
				view.querySelector( '.o-tot-live' ).textContent = money( total() );
			} else if ( undefined !== d.i ) {
				var boxes = view.querySelectorAll( '.o-otp input' ), digits = en( t.value ).replace( /\D/g, '' );
				// A whole code (paste or the keyboard's SMS suggestion) fills every box.
				var at = digits.length >= 5 ? 0 : +d.i;
				if ( digits.length < 5 ) { digits = digits.slice( -1 ); }
				t.value = '';
				digits.slice( 0, 5 - at ).split( '' ).forEach( function ( digit, n ) { boxes[ at + n ].value = fa( digit ); } );
				S.code = Array.prototype.map.call( boxes, function ( x ) { return en( x.value ); } ).join( '' );
				if ( digits ) { boxes[ Math.min( 4, at + digits.length ) ].focus(); }
				if ( 5 === S.code.length && ! S.busy ) { actions.verify(); }
			}
		} );
		root.addEventListener( 'keydown', function ( e ) {
			var t = e.target;
			if ( 'Enter' === e.key && 'INPUT' === t.tagName && 'checkbox' !== t.type ) {
				e.preventDefault();
				var main = view.querySelector( '.o-nav .o-go' );
				if ( main && ! main.disabled ) { main.click(); }
			}
			if ( undefined !== t.dataset.i && 'Backspace' === e.key && ! t.value && t.previousElementSibling ) { t.previousElementSibling.focus(); }
		} );
		render();
	}

	var boot = function ( scope ) {
		Array.prototype.forEach.call( scope.querySelectorAll( '.ms-order[data-config]' ), function ( el ) {
			if ( el.dataset.msReady ) { return; }
			el.dataset.msReady = '1';
			form( el );
		} );
	};
	boot( document );
	var hook = function () {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/widget', function ( $scope ) { boot( $scope[ 0 ] ); } );
	};
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hook();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hook );
	}
}() );
