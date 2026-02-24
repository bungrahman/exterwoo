<?php
/**
 * License Handler for Exterwoo
 * Based on GIVO pattern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Exterwoo_License {

	private static $remote_url    = 'https://jejakkreasi.com/eddtest.php'; 
	private static $item_id       = 'Exterwoo';
	private static $option_prefix = 'exterwoo_sys_';

	public static function is_active() {
		// Bypass for dev environments
		$home_url = home_url();
		if ( strpos( $home_url, 'jejakkreasi.com' ) !== false || strpos( $home_url, 'localhost' ) !== false || strpos( $home_url, '127.0.0.1' ) !== false ) {
			return true;
		}

		return ( get_option( self::$option_prefix . 'status' ) === 'valid' );
	}

	public static function get_key() {
		return get_option( self::$option_prefix . 'key', '' );
	}

	public static function process_action() {
		if ( ! isset( $_POST['exterwoo_license_action'] ) ) {
			return;
		}

		check_admin_referer( 'exterwoo_license_nonce' );

		$key = sanitize_text_field( $_POST['exterwoo_license_key'] );
		update_option( self::$option_prefix . 'key', $key );

		$action = $_POST['exterwoo_license_action']; // 'activate' or 'deactivate'

		if ( $action === 'activate' ) {
			self::activate( $key );
		} else {
			self::deactivate( $key );
		}
	}

	private static function activate( $key ) {
		$response = wp_remote_post( self::$remote_url, array(
			'body' => array(
				'edd_action' => 'activate_license',
				'license'    => $key,
				'item_name'  => self::$item_id,
				'url'        => home_url()
			),
			'timeout' => 15,
			'sslverify' => false
		) );

		if ( is_wp_error( $response ) ) {
			add_settings_error( 'exterwoo_notice', 'error', 'Koneksi gagal: ' . $response->get_error_message() );
			return;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ) );

		if ( isset( $data->success ) && $data->success ) {
			update_option( self::$option_prefix . 'status', $data->license );
			add_settings_error( 'exterwoo_notice', 'success', 'Lisensi berhasil diaktifkan! 🎉', 'updated' );
		} else {
			$msg = isset( $data->error ) ? self::get_error_message( $data->error ) : 'Gagal aktivasi.';
			add_settings_error( 'exterwoo_notice', 'error', $msg );
		}
	}

	private static function deactivate( $key ) {
		$response = wp_remote_post( self::$remote_url, array(
			'body' => array(
				'edd_action' => 'deactivate_license',
				'license'    => $key,
				'item_name'  => self::$item_id,
				'url'        => home_url()
			),
			'timeout' => 15,
			'sslverify' => false
		) );

		delete_option( self::$option_prefix . 'status' );
		add_settings_error( 'exterwoo_notice', 'success', 'Lisensi dinonaktifkan.', 'updated' );
	}

	private static function get_error_message( $error ) {
		switch ( $error ) {
			case 'expired' : return 'Lisensi telah kedaluwarsa.';
			case 'revoked' : return 'Lisensi telah diblokir.';
			case 'missing' : return 'Kunci lisensi tidak ditemukan.';
			case 'no_activations_left' : return 'Limit aktivasi tercapai.';
			default: return 'Kunci lisensi tidak valid.';
		}
	}

	public static function render_page() {
		$key    = self::get_key();
		$status = self::is_active();
		$is_valid = ( get_option( self::$option_prefix . 'status' ) === 'valid' );
		$is_dev = ( strpos( home_url(), 'jejakkreasi.com' ) !== false || strpos( home_url(), 'localhost' ) !== false || strpos( home_url(), '127.0.0.1' ) !== false );

		settings_errors( 'exterwoo_notice' );
		?>
		<div class="exterwoo-license-card card">
			<h2 class="exterwoo-settings-section-title"><?php _e( 'Aktivasi Lisensi', 'exterwoo' ); ?></h2>
			<form method="post" action="">
				<?php wp_nonce_field( 'exterwoo_license_nonce' ); ?>
				<table class="form-table">
					<tr>
						<th scope="row"><?php _e( 'License Key', 'exterwoo' ); ?></th>
						<td>
							<input type="password" name="exterwoo_license_key" value="<?php echo esc_attr( $key ); ?>" class="regular-text large-text" <?php echo ($is_valid && !$is_dev) ? 'readonly' : ''; ?>>
							<p class="description"><?php _e( 'Beli lisensi di <a href="https://jejakkreasi.com" target="_blank">jejakkreasi.com</a>', 'exterwoo' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php _e( 'Status', 'exterwoo' ); ?></th>
						<td>
							<?php if ( $status ) : ?>
								<span class="status-badge active">ACTIVE <?php echo $is_dev ? '(Dev Mode)' : ''; ?></span>
							<?php else : ?>
								<span class="status-badge inactive">INACTIVE</span>
							<?php endif; ?>
						</td>
					</tr>
				</table>
				
				<div class="submit-row">
					<?php if ( ! $is_valid || $is_dev ) : ?>
						<button type="submit" name="exterwoo_license_action" value="activate" class="button button-primary"><?php _e( 'Aktivasi Sekarang', 'exterwoo' ); ?></button>
					<?php else : ?>
						<button type="submit" name="exterwoo_license_action" value="deactivate" class="button button-secondary"><?php _e( 'Nonaktifkan Lisensi', 'exterwoo' ); ?></button>
					<?php endif; ?>
				</div>
			</form>
		</div>
		<style>
			.status-badge { padding: 5px 15px; border-radius: 50px; color: #fff; font-weight: bold; font-size: 11px; }
			.status-badge.active { background: #2ecc71; }
			.status-badge.inactive { background: #e74c3c; }
			.exterwoo-license-card { background: #fff; padding: 20px; border-radius: 8px; margin-top: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
			.submit-row { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
		</style>
		<?php
	}
}
