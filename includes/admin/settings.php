<?php
/**
 * Settings Page for Exterwoo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'exterwoo_add_settings_page' );
function exterwoo_add_settings_page() {
	add_menu_page(
		'Exterwoo Settings',
		'Exterwoo',
		'manage_options',
		'exterwoo-settings',
		'exterwoo_render_settings_page',
		'dashicons-cart',
		56
	);
}

function exterwoo_render_settings_page() {
	Exterwoo_License::process_action();
	$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : 'license';
	
	// Handle Marketplace Save
	if ( isset( $_POST['exterwoo_save_marketplaces'] ) ) {
		check_admin_referer( 'exterwoo_settings_nonce' );
		
		$marketplaces = isset( $_POST['exterwoo_marketplaces'] ) ? $_POST['exterwoo_marketplaces'] : array();
		$sanitized = array();
		foreach ( $marketplaces as $item ) {
			if ( ! empty( $item['name'] ) ) {
				$sanitized[] = array(
					'name' => sanitize_text_field( $item['name'] ),
					'slug' => sanitize_title( $item['name'] ),
					'logo' => esc_url_raw( $item['logo'] ),
				);
			}
		}
		update_option( 'exterwoo_marketplaces', $sanitized );
		add_settings_error( 'exterwoo_notice', 'success', __( 'Marketplace settings saved.', 'exterwoo' ), 'updated' );
	}

	$marketplaces = get_option( 'exterwoo_marketplaces', array(
		array( 'name' => 'Shopee', 'slug' => 'shopee', 'logo' => '' ),
		array( 'name' => 'Tokopedia', 'slug' => 'tokopedia', 'logo' => '' ),
		array( 'name' => 'TikTok Shop', 'slug' => 'tiktok', 'logo' => '' ),
	) );
	?>
	<div class="wrap exterwoo-admin-wrap">
		<div class="exterwoo-header">
			<h1>Exterwoo - Checkout Manager</h1>
			<p class="description">Kelola tombol checkout eksternal marketplace Anda dengan gaya modern.</p>
		</div>

		<?php settings_errors( 'exterwoo_notice' ); ?>

		<h2 class="nav-tab-wrapper">
			<a href="?page=exterwoo-settings&tab=license" class="nav-tab <?php echo $active_tab === 'license' ? 'nav-tab-active' : ''; ?>">🔑 Lisensi</a>
			<a href="?page=exterwoo-settings&tab=marketplaces" class="nav-tab <?php echo $active_tab === 'marketplaces' ? 'nav-tab-active' : ''; ?>">🛒 Marketplaces</a>
			<a href="?page=exterwoo-settings&tab=documentation" class="nav-tab <?php echo $active_tab === 'documentation' ? 'nav-tab-active' : ''; ?>">📖 Dokumentasi</a>
		</h2>

		<div class="exterwoo-settings-content">
			<?php if ( $active_tab === 'license' ) : ?>
				<?php Exterwoo_License::render_page(); ?>
			<?php elseif ( $active_tab === 'marketplaces' ) : ?>
				<div class="exterwoo-card">
					<h2 class="exterwoo-settings-section-title"><?php _e( 'Daftar Marketplace', 'exterwoo' ); ?></h2>
					<p class="description"><?php _e( 'Marketplace yang Anda tambahkan di bawah ini akan muncul sebagai opsi input link di halaman edit produk WooCommerce.', 'exterwoo' ); ?></p>
					
					<form method="post" action="">
						<?php wp_nonce_field( 'exterwoo_settings_nonce' ); ?>
						<div id="exterwoo-marketplaces-repeater" class="exterwoo-repeater-container">
							<div class="repeater-items">
								<?php foreach ( $marketplaces as $index => $mp ) : ?>
									<div class="repeater-item-modern">
										<div class="item-drag-handle"><span class="dashicons dashicons-menu"></span></div>
										<div class="item-main-fields">
											<div class="field-group">
												<label>Nama Marketplace</label>
												<input type="text" name="exterwoo_marketplaces[<?php echo $index; ?>][name]" value="<?php echo esc_attr($mp['name']); ?>" placeholder="Contoh: Shopee">
											</div>
											<div class="field-group logo-upload-group">
												<label>Logo Marketplace</label>
												<div class="exterwoo-logo-preview-wrapper">
													<img src="<?php echo !empty($mp['logo']) ? esc_url($mp['logo']) : EXTERWOO_URL . 'assets/images/placeholder.png'; ?>" class="exterwoo-logo-preview" style="max-height: 40px; <?php echo empty($mp['logo']) ? 'display:none;' : ''; ?>">
													<input type="hidden" name="exterwoo_marketplaces[<?php echo $index; ?>][logo]" value="<?php echo esc_attr($mp['logo']); ?>" class="exterwoo-logo-url">
													<button type="button" class="button exterwoo-upload-logo">Pilih Logo</button>
													<button type="button" class="button exterwoo-remove-logo" <?php echo empty($mp['logo']) ? 'style="display:none;"' : ''; ?>>Hapus</button>
												</div>
											</div>
										</div>
										<button type="button" class="remove-mp-modern" title="Hapus"><span class="dashicons dashicons-trash"></span></button>
									</div>
								<?php endforeach; ?>
							</div>
							<div class="repeater-actions">
								<button type="button" class="button button-secondary add-mp-modern">+ Tambah Marketplace</button>
							</div>
						</div>

						<div class="exterwoo-footer-action">
							<input type="submit" name="exterwoo_save_marketplaces" class="button button-primary button-hero" value="Simpan Marketplace">
						</div>
					</form>
				</div>
			<?php elseif ( $active_tab === 'documentation' ) : ?>
				<div class="exterwoo-card documentation-card">
					<h2 class="exterwoo-settings-section-title"><?php _e( 'Panduan Penggunaan', 'exterwoo' ); ?></h2>
					
					<div class="doc-section">
						<h3>1. Aktivasi Lisensi</h3>
						<p>Pergi ke tab <strong>Lisensi</strong> dan masukkan kode lisensi yang Anda miliki untuk mengaktifkan seluruh fitur plugin.</p>
					</div>

					<div class="doc-section">
						<h3>2. Konfigurasi Marketplace</h3>
						<p>Di tab <strong>Marketplaces</strong>, Anda dapat menentukan marketplace apa saja yang ingin Anda tampilkan (misal: Shopee, Tokopedia, TikTok Shop). Anda juga bisa mengunggah logo kustom untuk setiap marketplace.</p>
					</div>

					<div class="doc-section">
						<h3>3. Input Link Marketplace di Produk</h3>
						<p>Buka halaman edit produk WooCommerce (Simple atau Variable Product), scroll ke bawah ke bagian <strong>Exterwoo - Marketplace Links</strong>. Masukkan URL produk yang sesuai untuk masing-masing marketplace.</p>
					</div>

					<div class="doc-section">
						<h3>4. Otomatisasi Tombol</h3>
						<p>Plugin ini akan secara otomatis menyembunyikan tombol <strong>"Tambah ke Keranjang"</strong> bawaan WooCommerce jika Anda mengisi minimal satu link marketplace pada produk tersebut. Tombol akan digantikan dengan tombol marketplace yang rapi dan modern.</p>
					</div>
					
					<div class="doc-section alert-info">
						<p><strong>Tips:</strong> Pastikan link yang Anda masukkan diawali dengan <code>https://</code> agar tombol berfungsi dengan benar.</p>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<style>
		:root { --primary: #3b82f6; --bg-card: #ffffff; --border: #e5e7eb; --text-main: #1f2937; }
		.exterwoo-admin-wrap { max-width: 900px; margin: 30px auto; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif; }
		.exterwoo-header { margin-bottom: 25px; }
		.exterwoo-header h1 { font-weight: 800; font-size: 28px; margin: 0; color: var(--text-main); }
		.nav-tab-wrapper { border-bottom: none; margin-bottom: 20px; }
		.nav-tab { border: none !important; background: transparent !important; color: #6b7280 !important; font-weight: 600 !important; padding: 10px 20px !important; margin: 0 !important; }
		.nav-tab-active { color: var(--primary) !important; border-bottom: 3px solid var(--primary) !important; }
		.exterwoo-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: 1px solid var(--border); }
		.exterwoo-settings-section-title { font-size: 20px; font-weight: 700; margin-top: 0; margin-bottom: 10px; }
		.repeater-item-modern { display: flex; align-items: center; gap: 15px; padding: 15px; background: #f9fafb; border: 1px solid var(--border); border-radius: 8px; margin-bottom: 15px; transition: all 0.2s; }
		.repeater-item-modern:hover { border-color: var(--primary); box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
		.item-main-fields { display: grid; grid-template-columns: 1fr 2fr; gap: 15px; flex-grow: 1; }
		.field-group label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; color: #9ca3af; margin-bottom: 5px; }
		.field-group input { width: 100%; border-radius: 6px; border: 1px solid var(--border); padding: 8px 12px; }
		.remove-mp-modern { background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px; opacity: 0.6; }
		.remove-mp-modern:hover { opacity: 1; }
		.repeater-actions { margin-top: 20px; }
		.exterwoo-footer-action { margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; }
		.item-drag-handle { color: #d1d5db; cursor: move; }
		
		/* Documentation Styles */
		.doc-section { margin-bottom: 25px; }
		.doc-section h3 { font-size: 16px; font-weight: 700; margin-bottom: 8px; color: var(--text-main); }
		.doc-section p { color: #4b5563; line-height: 1.6; }
		.alert-info { background: #eff6ff; padding: 15px; border-left: 4px solid var(--primary); border-radius: 4px; }
		.alert-info p { margin: 0; color: #1e40af; }
	</style>

	<script>
		jQuery(document).ready(function($) {
			// Add record
			$('.add-mp-modern').click(function() {
				var index = $('.repeater-item-modern').length;
				var html = `
					<div class="repeater-item-modern">
						<div class="item-drag-handle"><span class="dashicons dashicons-menu"></span></div>
						<div class="item-main-fields">
							<div class="field-group">
								<label>Nama Marketplace</label>
								<input type="text" name="exterwoo_marketplaces[${index}][name]" placeholder="Nama Marketplace">
							</div>
							<div class="field-group logo-upload-group">
								<label>Logo Marketplace</label>
								<div class="exterwoo-logo-preview-wrapper">
									<img src="" class="exterwoo-logo-preview" style="max-height: 40px; display:none;">
									<input type="hidden" name="exterwoo_marketplaces[${index}][logo]" value="" class="exterwoo-logo-url">
									<button type="button" class="button exterwoo-upload-logo">Pilih Logo</button>
									<button type="button" class="button exterwoo-remove-logo" style="display:none;">Hapus</button>
								</div>
							</div>
						</div>
						<button type="button" class="remove-mp-modern" title="Hapus"><span class="dashicons dashicons-trash"></span></button>
					</div>
				`;
				$('.repeater-items').append(html);
			});

			// Remove record
			$(document).on('click', '.remove-mp-modern', function() {
				$(this).closest('.repeater-item-modern').remove();
			});

			// WP Media Upload
			$(document).on('click', '.exterwoo-upload-logo', function(e) {
				e.preventDefault();
				var button = $(this);
				var wrapper = button.closest('.exterwoo-logo-preview-wrapper');
				var preview = wrapper.find('.exterwoo-logo-preview');
				var input = wrapper.find('.exterwoo-logo-url');
				var removeBtn = wrapper.find('.exterwoo-remove-logo');

				var custom_uploader = wp.media({
					title: 'Pilih Logo Marketplace',
					button: { text: 'Gunakan Logo Ini' },
					multiple: false
				}).on('select', function() {
					var attachment = custom_uploader.state().get('selection').first().toJSON();
					preview.attr('src', attachment.url).show();
					input.val(attachment.url);
					removeBtn.show();
				}).open();
			});

			// Remove Logo
			$(document).on('click', '.exterwoo-remove-logo', function(e) {
				e.preventDefault();
				var wrapper = $(this).closest('.exterwoo-logo-preview-wrapper');
				wrapper.find('.exterwoo-logo-preview').attr('src', '').hide();
				wrapper.find('.exterwoo-logo-url').val('');
				$(this).hide();
			});
		});
	</script>
	<?php
}
