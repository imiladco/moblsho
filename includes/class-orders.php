<?php
/**
 * Online orders: storage, price calculation, phone verification and REST endpoints.
 *
 * SMS: class-sms.php sends the codes through the `moblshoo_send_otp` filter once an API key
 * is saved. Without a sender the form runs in test mode: any 5 digits are
 * accepted and the order is stored as "not verified".
 */

defined( 'ABSPATH' ) || exit;

class Moblshoo_Orders {

	const TYPE     = 'moblshoo_order';
	const SERVICES = array( 'sofa' => 'مبل و کاناپه', 'chair' => 'صندلی', 'carpet' => 'فرش', 'moquette' => 'موکت' );
	const DEVICES  = array( 'karcher' => 'کارچر آلمان', 'irani' => 'دستگاه ایرانی' );

	/** Price setting => default (toman). */
	const PRICES = array(
		'sofa_karcher'    => 150000,
		'sofa_irani'      => 100000,
		'cushion_karcher' => 250000,
		'cushion_irani'   => 180000,
		'chair_karcher'   => 80000,
		'chair_irani'     => 60000,
		'carpet_karcher'  => 90000,
		'carpet_irani'    => 60000,
		'moquette'        => 60000,
	);

	public static function init() {
		add_action( 'init', array( __CLASS__, 'post_type' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
		add_filter( 'manage_' . self::TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . self::TYPE . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_action( 'add_meta_boxes_' . self::TYPE, array( __CLASS__, 'meta_box' ) );
	}

	public static function sms_ready() {
		return has_filter( 'moblshoo_send_otp' );
	}

	/* ---------- admin ---------- */

	public static function post_type() {
		$caps = array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts' ), 'manage_options' );
		register_post_type(
			self::TYPE,
			array(
				'labels'       => array( 'name' => 'سفارش‌ها', 'singular_name' => 'سفارش', 'menu_name' => 'سفارش‌های آنلاین', 'edit_item' => 'جزئیات سفارش', 'not_found' => 'سفارشی ثبت نشده است' ),
				'public'       => false,
				'show_ui'      => true,
				'menu_icon'    => 'dashicons-clipboard',
				'supports'     => array( 'title' ),
				'capabilities' => $caps + array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap' => false,
			)
		);
	}

	public static function columns( $columns ) {
		return array( 'cb' => $columns['cb'], 'title' => 'سفارش', 'ms_phone' => 'تلفن', 'ms_visit' => 'زمان مراجعه', 'ms_total' => 'جمع کل', 'ms_verified' => 'تأیید شماره', 'date' => 'تاریخ ثبت' );
	}

	public static function column( $column, $id ) {
		$o = get_post_meta( $id, '_ms_order', true );
		if ( ! is_array( $o ) ) {
			return;
		}
		$values = array(
			'ms_phone'    => $o['phone'],
			'ms_visit'    => $o['day'] . ' | ' . $o['time'],
			'ms_total'    => number_format( $o['total'] ) . ' تومان',
			'ms_verified' => $o['verified'] ? 'تأیید شده' : 'تأیید نشده',
		);
		echo esc_html( $values[ $column ] ?? '' );
	}

	public static function meta_box() {
		add_meta_box( 'ms-order', 'اطلاعات سفارش', array( __CLASS__, 'details' ), self::TYPE, 'normal', 'high' );
	}

	public static function details( $post ) {
		$o = get_post_meta( $post->ID, '_ms_order', true );
		if ( is_array( $o ) ) {
			echo '<p style="white-space:pre-line;line-height:2.2">' . esc_html( self::text( $o ) ) . '</p>';
		}
	}

	private static function text( array $o ) {
		$lines = array(
			'نام: ' . $o['name'],
			'تلفن: ' . $o['phone'] . ( $o['verified'] ? ' (تأیید شده)' : ' (تأیید نشده)' ),
			'آدرس: ' . $o['address'],
			'زمان مراجعه: ' . $o['day'] . ' | ' . $o['time'] . ' (' . $o['date'] . ')',
			'خدمات: ' . $o['services'],
		);
		if ( $o['device'] ) {
			$lines[] = 'دستگاه: ' . $o['device'];
		}
		foreach ( $o['lines'] as $line ) {
			$lines[] = '- ' . $line[0] . ': ' . number_format( $line[1] ) . ' تومان';
		}
		$lines[] = 'جمع کل: ' . number_format( $o['total'] ) . ' تومان';
		return implode( "\n", $lines );
	}

	/* ---------- REST ---------- */

	public static function routes() {
		foreach ( array( 'otp', 'verify', 'order' ) as $route ) {
			register_rest_route(
				'moblshoo/v1',
				'/' . $route,
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'rest_' . $route ),
					'permission_callback' => '__return_true', // Public form; limited per address and phone below.
				)
			);
		}
	}

	private static function fail( $message, $status = 400 ) {
		return new WP_Error( 'moblshoo', $message, array( 'status' => $status ) );
	}

	/** Allows $max hits per $window seconds for one key. */
	private static function allow( $key, $max, $window ) {
		$name = 'ms_rate_' . md5( $key );
		$hits = (int) get_transient( $name );
		if ( $hits >= $max ) {
			return false;
		}
		set_transient( $name, $hits + 1, $window );
		return true;
	}

	private static function ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	private static function digits( $value ) {
		$value = str_replace( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), range( 0, 9 ), (string) $value );
		return preg_replace( '/\D/', '', $value );
	}

	public static function rest_otp( WP_REST_Request $request ) {
		$phone = self::digits( $request['phone'] );
		if ( ! preg_match( '/^09\d{9}$/', $phone ) ) {
			return self::fail( 'شماره موبایل درست نیست.' );
		}
		if ( ! self::sms_ready() ) {
			return array( 'ok' => true );
		}
		if ( ! self::allow( 'otp-ip-' . self::ip(), 10, HOUR_IN_SECONDS ) || ! self::allow( 'otp-' . $phone, 3, 10 * MINUTE_IN_SECONDS ) ) {
			return self::fail( 'درخواست‌ها زیاد است. کمی بعد دوباره تلاش کنید.', 429 );
		}
		if ( ! self::allow( 'otp-day', 300, DAY_IN_SECONDS ) ) { // Caps the SMS bill if the form is abused.
			return self::fail( 'ارسال پیامک موقتاً ممکن نیست. لطفاً تلفنی سفارش دهید.', 429 );
		}
		$code = (string) wp_rand( 10000, 99999 );
		if ( true !== apply_filters( 'moblshoo_send_otp', false, $phone, $code ) ) {
			return self::fail( 'ارسال پیامک انجام نشد. کمی بعد دوباره تلاش کنید.', 502 );
		}
		set_transient( 'ms_otp_' . $phone, array( 'hash' => wp_hash( $code ), 'tries' => 0, 'until' => time() + 3 * MINUTE_IN_SECONDS ), 3 * MINUTE_IN_SECONDS );
		return array( 'ok' => true );
	}

	public static function rest_verify( WP_REST_Request $request ) {
		$phone = self::digits( $request['phone'] );
		$code  = self::digits( $request['code'] );
		if ( 5 !== strlen( $code ) ) {
			return self::fail( 'کد ۵ رقمی را کامل وارد کنید.' );
		}
		if ( ! self::sms_ready() ) {
			return array( 'ok' => true, 'token' => '' );
		}
		$saved = get_transient( 'ms_otp_' . $phone );
		if ( ! $saved || $saved['until'] < time() || $saved['tries'] >= 5 ) {
			return self::fail( 'کد منقضی شده است. کد تازه بگیرید.' );
		}
		if ( ! hash_equals( $saved['hash'], wp_hash( $code ) ) ) {
			$saved['tries']++;
			set_transient( 'ms_otp_' . $phone, $saved, max( 1, $saved['until'] - time() ) );
			return self::fail( 'کد وارد شده درست نیست.' );
		}
		delete_transient( 'ms_otp_' . $phone );
		$token = wp_generate_password( 32, false );
		set_transient( 'ms_token_' . md5( $token ), $phone, HOUR_IN_SECONDS );
		return array( 'ok' => true, 'token' => $token );
	}

	/** Settings of the order widget on a published page; prices are never taken from the browser. */
	private static function widget_settings( $post_id, $widget_id ) {
		if ( 'publish' !== get_post_status( $post_id ) || ! class_exists( '\Elementor\Plugin' ) ) {
			return null;
		}
		$document = \Elementor\Plugin::$instance->documents->get( $post_id );
		if ( ! $document ) {
			return null;
		}
		$stack = (array) $document->get_elements_data();
		while ( $stack ) {
			$data = array_pop( $stack );
			if ( $data['id'] === $widget_id && 'ms-order' === ( $data['widgetType'] ?? '' ) ) {
				$element = \Elementor\Plugin::$instance->elements_manager->create_element_instance( $data );
				return $element ? $element->get_settings_for_display() : null;
			}
			$stack = array_merge( $stack, $data['elements'] ?? array() );
		}
		return null;
	}

	/** Same rules as lines() in order.js. */
	private static function quote( array $services, $device, WP_REST_Request $request, array $s ) {
		$price = function ( $key ) use ( $s ) {
			return max( 0, (int) ( $s[ 'price_' . $key ] ?? self::PRICES[ $key ] ) );
		};
		$count = function ( $key, $min, $max ) use ( $request ) {
			return max( $min, min( $max, (int) $request[ $key ] ) );
		};
		$fa    = function ( $n ) {
			return str_replace( range( 0, 9 ), array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ), (string) $n );
		};
		$lines = array();
		if ( in_array( 'sofa', $services, true ) ) {
			$seats   = $count( 'seats', 1, 100 );
			$lines[] = array( 'مبل و کاناپه (' . $fa( $seats ) . ' نفره)', $seats * $price( 'sofa_' . $device ) );
			if ( $request['cushion'] ) {
				$n       = $count( 'cn', 1, 100 );
				$lines[] = array( $fa( $n ) . ' عدد شست‌وشوی تشک و کوسن', $n * $price( 'cushion_' . $device ) );
			}
		}
		if ( in_array( 'chair', $services, true ) ) {
			$n       = $count( 'chairs', 1, 500 );
			$lines[] = array( 'صندلی (' . $fa( $n ) . ' نفره)', $n * $price( 'chair_' . $device ) );
		}
		foreach ( array( 'carpet' => 'فرش', 'moquette' => 'موکت' ) as $key => $label ) {
			if ( in_array( $key, $services, true ) ) {
				$m       = max( 1, min( 10000, round( (float) $request[ $key ], 1 ) ) );
				$lines[] = array( $label . ' (' . $fa( $m ) . ' متر)', (int) round( $m * $price( 'carpet' === $key ? 'carpet_' . $device : 'moquette' ) ) );
			}
		}
		return $lines;
	}

	public static function rest_order( WP_REST_Request $request ) {
		if ( $request['website'] ) { // Honeypot.
			return self::fail( 'ثبت سفارش انجام نشد.' );
		}
		$s = self::widget_settings( absint( $request['post'] ), sanitize_key( $request['widget'] ) );
		if ( null === $s ) {
			return self::fail( 'فرم پیدا نشد. صفحه را تازه کنید.' );
		}
		$services = array_values( array_intersect( array_keys( self::SERVICES ), (array) $request['services'] ) );
		$device   = isset( self::DEVICES[ (string) $request['device'] ] ) ? (string) $request['device'] : '';
		if ( ! $services || ( ! $device && array( 'moquette' ) !== $services ) ) {
			return self::fail( 'خدمات یا دستگاه انتخاب نشده است.' );
		}
		$name    = mb_substr( sanitize_text_field( (string) $request['name'] ), 0, 80 );
		$address = mb_substr( sanitize_text_field( (string) $request['address'] ), 0, 300 );
		$phone   = self::digits( $request['phone'] );
		$offset  = (int) $request['offset'];
		$time    = sanitize_text_field( (string) $request['time'] );
		$slots   = array_filter( array_map( 'trim', explode( "\n", (string) ( $s['slots'] ?? '' ) ) ) );
		if ( '' === $name || '' === $address || ! preg_match( '/^09\d{9}$/', $phone ) || $offset < 1 || $offset > 14 || ! in_array( $time, $slots, true ) ) {
			return self::fail( 'اطلاعات تماس یا زمان مراجعه کامل نیست.' );
		}
		$verified = false;
		if ( self::sms_ready() ) {
			$key = 'ms_token_' . md5( (string) $request['token'] );
			if ( get_transient( $key ) !== $phone ) {
				return self::fail( 'شماره موبایل تأیید نشده است.', 403 );
			}
			delete_transient( $key );
			$verified = true;
		}
		if ( ! self::allow( 'order-ip-' . self::ip(), 10, HOUR_IN_SECONDS ) ) {
			return self::fail( 'درخواست‌ها زیاد است. لطفاً تلفنی سفارش دهید.', 429 );
		}
		$lines = self::quote( $services, $device ? $device : 'irani', $request, $s );
		$order = array(
			'name'     => $name,
			'phone'    => $phone,
			'address'  => $address,
			'day'      => mb_substr( sanitize_text_field( (string) $request['day'] ), 0, 40 ),
			'date'     => wp_date( 'Y-m-d', time() + $offset * DAY_IN_SECONDS ),
			'time'     => $time,
			'services' => implode( '، ', array_map( function ( $k ) { return self::SERVICES[ $k ]; }, $services ) ),
			'device'   => array( 'moquette' ) === $services ? '' : self::DEVICES[ $device ],
			'lines'    => $lines,
			'total'    => array_sum( array_column( $lines, 1 ) ),
			'verified' => $verified,
		);
		$id = wp_insert_post( array( 'post_type' => self::TYPE, 'post_status' => 'private', 'post_title' => $name ), true );
		if ( is_wp_error( $id ) ) {
			return self::fail( 'ثبت سفارش انجام نشد. دوباره تلاش کنید.', 500 );
		}
		$code = 100000 + $id;
		wp_update_post( array( 'ID' => $id, 'post_title' => $code . ' — ' . $name ) );
		update_post_meta( $id, '_ms_order', wp_slash( $order ) );
		$to = sanitize_email( $s['notify_email'] ?? '' );
		wp_mail( $to ? $to : get_option( 'admin_email' ), 'سفارش تازه ' . $code, self::text( $order ) );

		return array( 'ok' => true, 'code' => $code, 'total' => $order['total'] );
	}
}
Moblshoo_Orders::init();
