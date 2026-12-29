<?php
/**
 * Updates through the normal WordPress "update now" link. The site itself downloads the release
 * listed in dist/update.json of the plugin repository; nothing has to connect to the site.
 */

defined( 'ABSPATH' ) || exit;

class Moblshoo_Updater {

	const MANIFEST = 'https://raw.githubusercontent.com/imiladco/moblsho/claude/gracious-planck-swatmr/dist/update.json';
	const CACHE    = 'moblshoo_update';
	const HEAD     = 'https://api.github.com/repos/imiladco/moblsho/commits/claude/gracious-planck-swatmr';
	const BRANCH   = 'claude/gracious-planck-swatmr';

	public static function init() {
		add_filter( 'update_plugins_github.com', array( __CLASS__, 'check' ), 10, 3 );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_link' ), 10, 2 );
		add_action( 'admin_post_moblshoo_check_update', array( __CLASS__, 'check_now' ) );
	}

	private static function file() {
		return plugin_basename( MOBLSHOO_DIR . 'moblshoo-core.php' );
	}

	public static function check( $update, $plugin_data, $plugin_file ) {
		if ( self::file() !== $plugin_file ) {
			return $update;
		}
		$release = get_transient( self::CACHE );
		if ( false === $release ) {
			$release = self::latest();
			set_transient( self::CACHE, $release, $release ? 10 * MINUTE_IN_SECONDS : MINUTE_IN_SECONDS );
		}
		if ( ! $release ) {
			return $update;
		}
		return array(
			'slug'    => 'moblshoo-core',
			'version' => sanitize_text_field( $release['version'] ),
			'url'     => 'https://github.com/imiladco/moblsho',
			'package' => esc_url_raw( $release['package'] ),
		);
	}

	/**
	 * The newest release. GitHub serves a branch address from a cache for some minutes, so the files
	 * are asked for by commit; the branch address is the fallback when the commit cannot be read.
	 */
	private static function latest() {
		if ( defined( 'MOBLSHOO_UPDATE_URL' ) ) {
			return self::manifest( MOBLSHOO_UPDATE_URL );
		}
		$response = wp_remote_get( self::HEAD, array( 'timeout' => 8, 'headers' => array( 'Accept' => 'application/vnd.github.sha' ) ) );
		$sha      = 200 === wp_remote_retrieve_response_code( $response ) ? trim( wp_remote_retrieve_body( $response ) ) : '';
		if ( preg_match( '/^[0-9a-f]{40}$/', $sha ) ) {
			$release = self::manifest( str_replace( self::BRANCH, $sha, self::MANIFEST ) );
			if ( $release ) {
				$release['package'] = str_replace( self::BRANCH, $sha, $release['package'] );
				return $release;
			}
		}
		return self::manifest( self::MANIFEST );
	}

	private static function manifest( $url ) {
		$response = wp_remote_get( $url, array( 'timeout' => 15 ) );
		$release  = 200 === wp_remote_retrieve_response_code( $response ) ? json_decode( wp_remote_retrieve_body( $response ), true ) : null;
		return isset( $release['version'], $release['package'] ) ? $release : array();
	}

	public static function row_link( $links, $file ) {
		if ( self::file() === $file && current_user_can( 'update_plugins' ) ) {
			$url     = wp_nonce_url( admin_url( 'admin-post.php?action=moblshoo_check_update' ), 'moblshoo_check_update' );
			$links[] = '<a href="' . esc_url( $url ) . '">بررسی نسخه‌ی تازه</a>';
		}
		return $links;
	}

	public static function check_now() {
		if ( ! current_user_can( 'update_plugins' ) ) {
			wp_die( 'دسترسی ندارید.' );
		}
		check_admin_referer( 'moblshoo_check_update' );
		delete_transient( self::CACHE );
		delete_site_transient( 'update_plugins' );
		wp_update_plugins();
		wp_safe_redirect( admin_url( 'plugins.php' ) );
		exit;
	}
}
Moblshoo_Updater::init();
