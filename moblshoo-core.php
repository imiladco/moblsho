<?php
/**
 * Plugin Name: Moblshoo Core
 * Description: ویجت‌های اختصاصی المنتور برای سایت مبل شو.
 * Version: 0.25.2
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Text Domain: moblshoo
 * Update URI: https://github.com/imiladco/moblsho
 */

defined( 'ABSPATH' ) || exit;

define( 'MOBLSHOO_VER', '0.25.2' );
define( 'MOBLSHOO_DIR', plugin_dir_path( __FILE__ ) );
define( 'MOBLSHOO_URL', plugin_dir_url( __FILE__ ) );

require_once MOBLSHOO_DIR . 'includes/class-orders.php';
require_once MOBLSHOO_DIR . 'includes/class-sms.php';
require_once MOBLSHOO_DIR . 'includes/class-updater.php';

function moblshoo_register_assets() {
	wp_register_style( 'moblshoo-order', MOBLSHOO_URL . 'assets/css/order.css', array( 'moblshoo' ), MOBLSHOO_VER );
	wp_register_script( 'moblshoo-order', MOBLSHOO_URL . 'assets/js/order.js', array(), MOBLSHOO_VER, true );
	wp_register_style( 'moblshoo', MOBLSHOO_URL . 'assets/css/moblshoo.css', array(), MOBLSHOO_VER );
	wp_register_script( 'moblshoo', MOBLSHOO_URL . 'assets/js/moblshoo.js', array(), MOBLSHOO_VER, true );
}
add_action( 'wp_enqueue_scripts', 'moblshoo_register_assets', 5 );
add_action( 'elementor/frontend/after_register_styles', 'moblshoo_register_assets' );

add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category( 'moblshoo', array( 'title' => 'مبل شو' ) );
	}
);

add_action(
	'elementor/widgets/register',
	function ( $manager ) {
		require_once MOBLSHOO_DIR . 'includes/class-widget.php';
		$widgets = array( 'header', 'hero', 'heading', 'features', 'before-after', 'services', 'compare', 'testimonials', 'brands', 'coverage', 'faq', 'order', 'cta', 'footer', 'button', 'list', 'social', 'table', 'areas', 'about-map' );
		foreach ( $widgets as $file ) {
			require_once MOBLSHOO_DIR . 'includes/widgets/class-' . $file . '.php';
			$class = 'Moblshoo_' . str_replace( '-', '_', ucwords( $file, '-' ) );
			$manager->register( new $class() );
		}
	}
);

// Elementor keeps rendered widget output. A page rendered while this plugin was off (during an update)
// would stay without its widgets, so the cache is emptied after every activation and version change.
register_activation_hook( __FILE__, function () {
	delete_option( 'moblshoo_cache_ver' );
} );
add_action( 'init', function () {
	if ( MOBLSHOO_VER !== get_option( 'moblshoo_cache_ver' ) && did_action( 'elementor/loaded' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
		update_option( 'moblshoo_cache_ver', MOBLSHOO_VER );
	}
}, 99 );
