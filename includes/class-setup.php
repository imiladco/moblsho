<?php
/**
 * One click setup of the site-wide header and footer templates (inner-page look).
 * The previous content of a template is kept and can be restored.
 */

defined( 'ABSPATH' ) || exit;

class Moblshoo_Setup {

	const PAGE   = 'moblshoo-setup';
	const BACKUP = '_moblshoo_backup';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_moblshoo_setup', array( __CLASS__, 'run' ) );
	}

	public static function menu() {
		add_management_page( 'هدر و فوتر مبل شو', 'هدر و فوتر مبل شو', 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
	}

	private static function templates( $type ) {
		return get_posts(
			array(
				'post_type'   => 'elementor_library',
				'numberposts' => 100,
				'post_status' => 'any',
				'meta_key'    => '_elementor_template_type', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $type, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
	}

	private static function element( $type, array $settings, array $elements = array() ) {
		$element = array( 'id' => substr( md5( wp_generate_uuid4() ), 0, 7 ), 'settings' => $settings, 'elements' => $elements, 'isInner' => false );
		return 'container' === $type ? $element + array( 'elType' => 'container' ) : $element + array( 'elType' => 'widget', 'widgetType' => $type );
	}

	private static function section( array $widgets, $full, $top = 0 ) {
		$box = function ( $t, $side ) {
			return array( 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $side, 'bottom' => '0', 'left' => (string) $side, 'isLinked' => false );
		};
		$settings = array(
			'content_width'  => $full ? 'full' : 'boxed',
			'flex_gap'       => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
			'padding'        => $box( $top, $full ? 0 : 20 ),
			'padding_mobile' => $box( min( $top, 36 ), $full ? 0 : 16 ),
		);
		if ( ! $full ) {
			$settings['boxed_width'] = array( 'unit' => 'px', 'size' => 1320 );
		}
		return self::element( 'container', $settings, $widgets );
	}

	private static function content( $type ) {
		if ( 'header' === $type ) {
			return array( self::section( array( self::element( 'ms-header', array( 'variant' => 'light' ) ) ), true ) );
		}
		return array(
			self::section( array( self::element( 'ms-cta', array() ) ), false, 80 ),
			self::section( array( self::element( 'ms-footer', array( 'variant' => 'dark', 'copy' => 'تمامی حقوق مادی و معنوی برای این سایت محفوظ می باشد' ) ) ), true ),
		);
	}

	public static function page() {
		$notice = get_transient( 'moblshoo_setup_notice' );
		delete_transient( 'moblshoo_setup_notice' );
		?>
		<div class="wrap">
			<h1>هدر و فوتر مبل شو</h1>
			<?php if ( $notice ) : ?>
				<div class="notice notice-info"><p><?php echo esc_html( $notice ); ?></p></div>
			<?php endif; ?>
			<p>محتوای قالب انتخاب‌شده با ویجت‌های مبل شو جایگزین می‌شود. محتوای قبلی نگه داشته می‌شود و می‌توانید برگردانید. شرایط نمایش قالب تغییر نمی‌کند.</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="moblshoo_setup">
				<?php wp_nonce_field( 'moblshoo_setup' ); ?>
				<table class="form-table" role="presentation">
					<?php foreach ( array( 'header' => array( 'قالب هدر', 4102 ), 'footer' => array( 'قالب فوتر', 8596 ) ) as $type => $row ) : ?>
						<tr>
							<th><label for="ms-<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $row[0] ); ?></label></th>
							<td>
								<select id="ms-<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $type ); ?>">
									<option value="0">— بدون تغییر —</option>
									<?php foreach ( self::templates( $type ) as $post ) : ?>
										<option value="<?php echo (int) $post->ID; ?>"<?php selected( $post->ID, $row[1] ); ?>><?php echo esc_html( $post->post_title . ' (#' . $post->ID . ')' ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
				<p>
					<button class="button button-primary" name="task" value="apply">ساخت هدر و فوتر</button>
					<button class="button" name="task" value="restore">برگرداندن محتوای قبلی</button>
				</p>
			</form>
		</div>
		<?php
	}

	/** Saves through Elementor so that its caches and CSS are rebuilt. */
	private static function save( $id, array $elements ) {
		$document = \Elementor\Plugin::$instance->documents->get( $id, false );
		if ( ! $document ) {
			return false;
		}
		$type = get_post_meta( $id, '_elementor_template_type', true );
		$ok   = $document->save( array( 'elements' => $elements ) );
		update_post_meta( $id, '_elementor_template_type', $type ); // A save must never change what the template is.
		return (bool) $ok;
	}

	public static function run() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'دسترسی ندارید.' );
		}
		check_admin_referer( 'moblshoo_setup' );
		$restore = isset( $_POST['task'] ) && 'restore' === $_POST['task'];
		$done    = array();
		foreach ( array( 'header' => 'هدر', 'footer' => 'فوتر' ) as $type => $label ) {
			$id = isset( $_POST[ $type ] ) ? absint( $_POST[ $type ] ) : 0;
			if ( ! $id || 'elementor_library' !== get_post_type( $id ) || get_post_meta( $id, '_elementor_template_type', true ) !== $type ) {
				continue;
			}
			if ( $restore ) {
				$old = json_decode( (string) get_post_meta( $id, self::BACKUP, true ), true );
				$ok  = is_array( $old ) && self::save( $id, $old );
			} else {
				// Keep the first original only, so applying twice does not overwrite it.
				if ( ! metadata_exists( 'post', $id, self::BACKUP ) ) {
					$current = get_post_meta( $id, '_elementor_data', true );
					update_post_meta( $id, self::BACKUP, wp_slash( $current ? $current : '[]' ) );
				}
				$ok = self::save( $id, self::content( $type ) );
			}
			$done[] = $label . ( $ok ? ': انجام شد' : ': انجام نشد' );
		}
		set_transient( 'moblshoo_setup_notice', $done ? implode( ' · ', $done ) : 'قالبی انتخاب نشده بود.', MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'tools.php?page=' . self::PAGE ) );
		exit;
	}
}
Moblshoo_Setup::init();
