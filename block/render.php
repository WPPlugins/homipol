<?php
/**
 * Front end of the block: the box that the Homipol script fills with the search box.
 *
 * @package Homipol
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$homipol_theme = isset( $attributes['theme'] ) ? $attributes['theme'] : 'auto';
?>
<div <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	<?php echo wp_kses( homipol_box_html( $homipol_theme ), homipol_box_kses() ); ?>
</div>
