<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'woocommerce_product_options_general_product_data', 'exterwoo_add_marketplace_fields' );
function exterwoo_add_marketplace_fields() {
	$marketplaces = get_option( 'exterwoo_marketplaces', array() );
	
	echo '<div class="options_group">';
	echo '<h3>' . __( 'Marketplace Checkout URLs', 'exterwoo' ) . '</h3>';

	foreach ( $marketplaces as $mp ) {
		$mp_name = $mp['name'];
		$mp_slug = sanitize_title( $mp_name );
		$field_id = '_exterwoo_url_' . $mp_slug;

		woocommerce_wp_text_input( array(
			'id'          => $field_id,
			'label'       => sprintf( __( '%s URL', 'exterwoo' ), $mp_name ),
			'placeholder' => 'https://...',
			'desc_tip'    => 'true',
			'description' => sprintf( __( 'Masukkan URL produk di %s', 'exterwoo' ), $mp_name ),
		) );
	}

	echo '</div>';

	echo '</div>';
}

add_action( 'woocommerce_process_product_meta', 'exterwoo_save_marketplace_fields' );
function exterwoo_save_marketplace_fields( $post_id ) {
	$marketplaces = get_option( 'exterwoo_marketplaces', array() );

	foreach ( $marketplaces as $mp ) {
		$mp_slug = sanitize_title( $mp['name'] );
		$field_id = '_exterwoo_url_' . $mp_slug;
		$value = isset( $_POST[$field_id] ) ? esc_url_raw( $_POST[$field_id] ) : '';
		update_post_meta( $post_id, $field_id, $value );
	}

}
