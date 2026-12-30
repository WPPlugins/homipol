<?php
/**
 * Dependencies of the block editor script (written by hand: the script needs no build step).
 *
 * @package Homipol
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
	'version'      => '1.0.0',
);
