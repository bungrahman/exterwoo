<?php
/**
 * Exterwoo Uninstall
 *
 * Fired when the plugin is uninstalled.
 * This script deletes all plugin options and product meta data.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// List of options to delete
$options = array(
	'exterwoo_license_key',
	'exterwoo_marketplaces',
	'exterwoo_sys_key',
	'exterwoo_sys_status'
);

foreach ( $options as $option ) {
	delete_option( $option );
}

// Delete product meta selectively
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_exterwoo_%'" );
