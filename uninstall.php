<?php
/**
 * Clean-up on uninstall: the plugin stores nothing except the settings of its classic widget.
 *
 * @package Homipol
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'widget_homipol_search' );
