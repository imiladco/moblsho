<?php
/**
 * Verification codes through the BehinPayam web service (V4).
 *
 * The API key is entered by a site admin in the dashboard and kept in the options table;
 * it is never printed back into a page. Docs: https://www.behinpayam.com/uapi/v4/
 */

defined( 'ABSPATH' ) || exit;

class Moblshoo_Sms {

	const OPTION = 'moblshoo_sms';
	const API    = 'https://www.behinpayam.com/uapi/v4/';
	const PAGE   = 'moblshoo-sms';

	public static function init() {
		if ( '' !== self::setting( 'key' ) ) {
			add_filter( 'moblshoo_send_otp', array( __CLASS__, 'send' ), 10, 3 );
		}
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_moblshoo_sms', array( __CLASS__, 'save' ) );
	}

	private static function setting( $name ) {
		$o = (array) get_option( self::OPTION, array() );
		return (string) ( $o[ $name ] ?? '' );
	}

	/** Sends one code. SendOtp uses the panel's fixed text; a template key selects an own approved text. */
	public static function send( $sent, $phone, $code ) {
		if ( true === $sent ) {
			return true;
		}
		return true === self::request( $phone, $code );
	}

	/** @return true|string True when the panel accepted the message, otherwise the reason. */
	private static function request( $phone, $code ) {
		$body     = array(
			'apiKey'      => self::setting( 'key' ),
			'destination' => (int) ( '98' . substr( $phone, 1 ) ),
		);
		$template = self::setting( 'template' );
		if ( '' === $template ) {
			$method       = 'SendOtp';
			$body['code'] = (string) $code;
		} else {
			$method             = 'SendTokenSingle';
			$body['templateKey'] = $template;
			$body['p1']          = (string) $code;
		}
		$response = wp_remote_post(
			self::API . $method,
			array(
				'timeout' => 15,
				'headers' => array( 'Content-Type' => 'application/json', 'Accept' => 'application/json' ),
				'body'    => wp_json_encode( $body ),
			)
		);
		if ( is_wp_error( $response ) ) {
			$error = $response->get_error_message();
		} else {
			$data = json_decode( wp_remote_retrieve_body( $response ), true );
			if ( ! empty( $data['success'] ) ) {
				return true;
			}
			$error = 'HTTP ' . wp_remote_retrieve_response_code( $response );
			if ( ! empty( $data['error'] ) ) {
				$error = (int) ( $data['errorCode'] ?? 0 ) . ' - ' . sanitize_text_field( $data['error'] );
			}
		}
		error_log( 'Moblshoo SMS: ' . $error ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return $error;
	}

	public static function menu() {
		add_submenu_page( 'edit.php?post_type=' . Moblshoo_Orders::TYPE, 'تنظیمات پیامک', 'تنظیمات پیامک', 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
	}

	public static function page() {
		$notice = get_transient( 'moblshoo_sms_notice' );
		delete_transient( 'moblshoo_sms_notice' );
		$has_key = '' !== self::setting( 'key' );
		?>
		<div class="wrap">
			<h1>تنظیمات پیامک (بهین‌پیام)</h1>
			<?php if ( $notice ) : ?>
				<div class="notice notice-info"><p><?php echo esc_html( $notice ); ?></p></div>
			<?php endif; ?>
			<p><?php echo $has_key ? 'تأیید پیامکی فعال است.' : 'تا وقتی کلید وارد نشده، فرم سفارش در حالت آزمایشی است و پیامکی نمی‌فرستد.'; ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="moblshoo_sms">
				<?php wp_nonce_field( 'moblshoo_sms' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="ms-key">کلید API</label></th>
						<td>
							<input id="ms-key" name="key" type="password" class="regular-text" dir="ltr" autocomplete="new-password" placeholder="<?php echo $has_key ? 'ذخیره شده؛ برای تغییر کلید تازه وارد کنید' : ''; ?>">
							<?php if ( $has_key ) : ?>
								<p><label><input type="checkbox" name="remove" value="1"> حذف کلید ذخیره‌شده</label></p>
							<?php endif; ?>
							<p class="description">در پنل، دسترسی «ارسال» و OTP کلید فعال و IP سرور سایت مجاز باشد.</p>
						</td>
					</tr>
					<tr>
						<th><label for="ms-template">کلید قالب (اختیاری)</label></th>
						<td>
							<input id="ms-template" name="template" type="text" class="regular-text" dir="ltr" value="<?php echo esc_attr( self::setting( 'template' ) ); ?>">
							<p class="description">خالی: متن ثابت سامانه ارسال می‌شود. برای متن اختصاصی، کلید قالب تأییدشده‌ای را وارد کنید که کد را در پارامتر اول دارد.</p>
						</td>
					</tr>
					<tr>
						<th><label for="ms-test">ارسال آزمایشی به</label></th>
						<td><input id="ms-test" name="test" type="tel" class="regular-text" dir="ltr" placeholder="09xxxxxxxxx"></td>
					</tr>
				</table>
				<?php submit_button( 'ذخیره' ); ?>
			</form>
		</div>
		<?php
	}

	public static function save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'دسترسی ندارید.' );
		}
		check_admin_referer( 'moblshoo_sms' );
		$key = isset( $_POST['key'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['key'] ) ) ) : '';
		if ( ! empty( $_POST['remove'] ) ) {
			$key = '';
		} elseif ( '' === $key ) {
			$key = self::setting( 'key' );
		}
		$template = isset( $_POST['template'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['template'] ) ) ) : '';
		update_option( self::OPTION, array( 'key' => $key, 'template' => $template ), false );

		$notice = 'ذخیره شد.';
		$phone  = isset( $_POST['test'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['test'] ) ) ) : '';
		if ( '' !== $phone ) {
			if ( '' === $key || ! preg_match( '/^09\d{9}$/', $phone ) ) {
				$notice .= ' برای ارسال آزمایشی کلید و شماره‌ی درست لازم است.';
			} else {
				$result  = self::request( $phone, (string) wp_rand( 10000, 99999 ) );
				$notice .= true === $result ? ' پیامک آزمایشی ارسال شد.' : ' ارسال ناموفق: ' . $result;
			}
		}
		set_transient( 'moblshoo_sms_notice', $notice, MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . Moblshoo_Orders::TYPE . '&page=' . self::PAGE ) );
		exit;
	}
}
Moblshoo_Sms::init();
