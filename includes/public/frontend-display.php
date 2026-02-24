<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Check if product has any active marketplace URLs
 */
function exterwoo_has_active_marketplaces( $product_id ) {
	if ( ! Exterwoo_License::is_active() ) {
		return false;
	}

	$marketplaces = get_option( 'exterwoo_marketplaces', array() );
	if ( empty( $marketplaces ) ) {
		return false;
	}

	foreach ( $marketplaces as $mp ) {
		$mp_slug = sanitize_title( $mp['name'] );
		$meta_key = '_exterwoo_url_' . $mp_slug;
		$url = get_post_meta( $product_id, $meta_key, true );

		if ( ! empty( $url ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Add body class if product has active marketplaces
 */
add_filter( 'body_class', 'exterwoo_add_body_class' );
function exterwoo_add_body_class( $classes ) {
	if ( is_product() ) {
		global $post;
		if ( exterwoo_has_active_marketplaces( $post->ID ) ) {
			$classes[] = 'exterwoo-has-marketplaces';
		}
	}
	return $classes;
}

// Loop Hiding (using filter for better compatibility in lists)
add_filter( 'woocommerce_loop_add_to_cart_link', 'exterwoo_hide_loop_add_to_cart', 10, 2 );
function exterwoo_hide_loop_add_to_cart( $html, $product ) {
	if ( exterwoo_has_active_marketplaces( $product->get_id() ) ) {
		return '';
	}
	return $html;
}

// Single Product Page Marketplace Buttons
add_action( 'woocommerce_after_add_to_cart_button', 'exterwoo_display_buttons_single_product' ); // Fallback if not hidden
add_action( 'woocommerce_single_product_summary', 'exterwoo_display_buttons_single_product_alt', 31 ); // Render even if default is hidden
function exterwoo_display_buttons_single_product() {
	exterwoo_render_marketplace_buttons( 'single' );
}
function exterwoo_display_buttons_single_product_alt() {
	// If the default button was hidden, we need a hook to render ours since 'woocommerce_after_add_to_cart_button' won't fire
	global $post;
	if ( exterwoo_has_active_marketplaces( $post->ID ) ) {
		exterwoo_render_marketplace_buttons( 'single' );
	}
}

// Shop Loop Marketplace Buttons
add_action( 'woocommerce_after_shop_loop_item', 'exterwoo_display_buttons_shop_loop', 15 );
function exterwoo_display_buttons_shop_loop() {
	exterwoo_render_marketplace_buttons( 'loop' );
}

/**
 * Render Marketplace Buttons
 *
 * @param string $context 'single' or 'loop'
 */
function exterwoo_render_marketplace_buttons( $context ) {
	static $rendered = array(); // Prevent double rendering on single product page due to multiple hooks
	
	global $product;
	if ( ! $product ) {
		return;
	}

	$product_id = $product->get_id();
	$unique_key = $context . '_' . $product_id;
	if ( isset( $rendered[$unique_key] ) ) {
		return;
	}

	if ( ! Exterwoo_License::is_active() ) {
		return;
	}

	$marketplaces = get_option( 'exterwoo_marketplaces', array() );
	$buttons_to_render = array();

	foreach ( $marketplaces as $mp ) {
		$mp_slug = sanitize_title( $mp['name'] );
		$meta_key = '_exterwoo_url_' . $mp_slug;
		$url = get_post_meta( $product_id, $meta_key, true );

		if ( ! empty( $url ) ) {
			$buttons_to_render[] = array(
				'text'  => sprintf( __( 'Beli di %s', 'exterwoo' ), $mp['name'] ),
				'url'   => $url,
				'class' => 'exterwoo-' . $mp_slug,
				'logo'  => $mp['logo']
			);
		}
	}

	if ( empty( $buttons_to_render ) ) {
		return;
	}

	$rendered[$unique_key] = true;

	echo '<div class="exterwoo-buttons-container exterwoo-' . esc_attr( $context ) . '">';
	foreach ( $buttons_to_render as $btn ) {
		$logo_html = ! empty( $btn['logo'] ) ? '<img src="' . esc_url( $btn['logo'] ) . '" class="exterwoo-logo" alt=""> ' : '';
		echo '<a href="' . esc_url( $btn['url'] ) . '" class="exterwoo-button ' . esc_attr( $btn['class'] ) . '" target="_blank" rel="nofollow">' . $logo_html . esc_html( $btn['text'] ) . '</a>';
	}
	echo '</div>';
}
