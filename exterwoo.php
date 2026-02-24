<?php
/**
 * Plugin Name: Exterwoo - Marketplace Checkout Buttons
 * Plugin URI:  #
 * Description: Adds marketplace checkout buttons to WooCommerce products with advanced license management.
 * Version:     1.1.0
 * Author:      Antigravity
 * Text Domain: exterwoo
 * WC tested up to: 8.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define Constants
define( 'EXTERWOO_VERSION', '1.1.0' );
define( 'EXTERWOO_PATH', plugin_dir_path( __FILE__ ) );
define( 'EXTERWOO_URL', plugin_dir_url( __FILE__ ) );

// Load logic
require_once EXTERWOO_PATH . 'includes/admin/class-exterwoo-license.php';
require_once EXTERWOO_PATH . 'includes/admin/settings.php';
require_once EXTERWOO_PATH . 'includes/admin/admin-product-meta.php';
require_once EXTERWOO_PATH . 'includes/public/frontend-display.php';

// Register activation hook
register_activation_hook( __FILE__, 'exterwoo_activate' );
function exterwoo_activate() {
	if ( ! get_option( 'exterwoo_marketplaces' ) ) {
		update_option( 'exterwoo_marketplaces', array(
			array( 'name' => 'Shopee', 'slug' => 'shopee', 'logo' => '' ),
			array( 'name' => 'Tokopedia', 'slug' => 'tokopedia', 'logo' => '' ),
			array( 'name' => 'TikTok Shop', 'slug' => 'tiktok', 'logo' => '' ),
		) );
	}
}

// Register styles/scripts
add_action( 'wp_enqueue_scripts', 'exterwoo_enqueue_styles' );
function exterwoo_enqueue_styles() {
	wp_enqueue_style( 'exterwoo-public', EXTERWOO_URL . 'assets/css/exterwoo-public.css', array(), EXTERWOO_VERSION );
}

add_action( 'admin_enqueue_scripts', 'exterwoo_enqueue_admin_scripts' );
function exterwoo_enqueue_admin_scripts( $hook ) {
	$is_product_page = ( 'post.php' == $hook || 'post-new.php' == $hook );
	$is_settings_page = ( strpos( $hook, 'exterwoo-settings' ) !== false );

	if ( ! $is_product_page && ! $is_settings_page ) {
		return;
	}
	
	if ( $is_product_page ) {
		global $post;
		if ( ! $post || $post->post_type !== 'product' ) {
			return;
		}
	}

	if ( $is_settings_page ) {
		wp_enqueue_media();
	}

	wp_enqueue_style( 'exterwoo-admin-styles', EXTERWOO_URL . 'assets/css/admin-styles.css', array(), EXTERWOO_VERSION );
}

// Global License Notice
add_action( 'admin_notices', 'exterwoo_license_notice' );
function exterwoo_license_notice() {
	if ( ! Exterwoo_License::is_active() ) {
		$screen = get_current_screen();
		if ( strpos( $screen->id, 'exterwoo' ) !== false || $screen->id === 'product' ) {
			?>
			<div class="notice notice-warning is-dismissible">
				<p><strong>Exterwoo License:</strong> Anda belum mengaktifkan lisensi. Fitur checkout marketplace di frontend mungkin tidak akan muncul. <a href="<?php echo admin_url('admin.php?page=exterwoo-settings'); ?>">Aktifkan Lisensi bray!</a></p>
			</div>
			<?php
		}
	}
}
