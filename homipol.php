<?php
/**
 * Plugin Name:       Homipol – Search Deals from Polish Store Flyers
 * Plugin URI:        https://homipol.com/widget/
 * Description:       Free search box for current promotions from Polish store flyers. Add it as a block, the [homipol] shortcode or a widget.
 * Version:           1.0.0
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Author:            Homipol
 * Author URI:        https://homipol.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       homipol
 *
 * @package Homipol
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HOMIPOL_VERSION', '1.0.0' );

/**
 * The Homipol embed script. It turns every `.homipol-okienko` box into the search box (a frame from homipol.com),
 * creates the frame only when the box comes near the screen and adjusts its height. Documented in readme.txt
 * ("External services").
 */
define( 'HOMIPOL_SCRIPT_URL', 'https://homipol.com/okienko.js' );

/**
 * Registers the embed script (enqueued only on pages that show a box) and the block.
 */
function homipol_register() {
	wp_register_script(
		'homipol-okienko',
		HOMIPOL_SCRIPT_URL,
		array(),
		HOMIPOL_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);

	register_block_type( __DIR__ . '/block' );
}
add_action( 'init', 'homipol_register' );

/**
 * Normalises the look setting: `light` / `dark` (also the Polish `jasny` / `ciemny`), anything else = `auto`
 * (the box matches the colours of the page by itself).
 *
 * @param mixed $theme Look from the block, the shortcode or the widget.
 * @return string auto|light|dark
 */
function homipol_sanitize_theme( $theme ) {
	$theme = strtolower( trim( (string) $theme ) );
	if ( 'light' === $theme || 'jasny' === $theme ) {
		return 'light';
	}
	if ( 'dark' === $theme || 'ciemny' === $theme ) {
		return 'dark';
	}
	return 'auto';
}

/**
 * HTML of one search box: an empty box that the Homipol script fills. Also enqueues the script.
 *
 * @param string $theme auto|light|dark.
 * @return string Escaped HTML.
 */
function homipol_box_html( $theme = 'auto' ) {
	wp_enqueue_script( 'homipol-okienko' );

	$attributes = array(
		'class'       => 'homipol-okienko',
		'data-modul'  => 'szukaj',
		'data-klient' => 'wordpress',
	);
	$theme      = homipol_sanitize_theme( $theme );
	if ( 'light' === $theme ) {
		$attributes['data-motyw'] = 'jasny';
	} elseif ( 'dark' === $theme ) {
		$attributes['data-motyw'] = 'ciemny';
	}

	$html = '<div';
	foreach ( $attributes as $name => $value ) {
		$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}
	return $html . '></div>';
}

/**
 * Tags and attributes allowed in the box HTML, for wp_kses() where the box is printed.
 *
 * @return array
 */
function homipol_box_kses() {
	return array(
		'div' => array(
			'class'       => true,
			'data-modul'  => true,
			'data-klient' => true,
			'data-motyw'  => true,
		),
	);
}

/**
 * Shortcode `[homipol]`, optionally `[homipol theme="light"]` / `[homipol theme="dark"]`
 * (Polish: `[homipol motyw="jasny"]` / `[homipol motyw="ciemny"]`).
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function homipol_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'theme' => 'auto',
			'motyw' => '',
		),
		$atts,
		'homipol'
	);
	return homipol_box_html( '' !== $atts['motyw'] ? $atts['motyw'] : $atts['theme'] );
}
add_shortcode( 'homipol', 'homipol_shortcode' );

require_once __DIR__ . '/includes/class-homipol-widget.php';

/**
 * Widget for classic sidebars.
 */
function homipol_register_widget() {
	register_widget( 'Homipol_Widget' );
}
add_action( 'widgets_init', 'homipol_register_widget' );
