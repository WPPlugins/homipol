<?php
/**
 * Widget for classic sidebars (Appearance → Widgets in themes without the block widget editor).
 *
 * @package Homipol
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Homipol search box as a classic widget: optional title and the look of the box.
 */
class Homipol_Widget extends WP_Widget {

	/**
	 * Sets up the widget name and description.
	 */
	public function __construct() {
		parent::__construct(
			'homipol_search',
			__( 'Homipol flyer deals search', 'homipol' ),
			array(
				'description'           => __( 'Search box for current promotions from Polish store flyers.', 'homipol' ),
				'show_instance_in_rest' => true,
			)
		);
	}

	/**
	 * Front end of the widget.
	 *
	 * @param array $args     Sidebar arguments (before_widget, after_widget, before_title, after_title).
	 * @param array $instance Saved settings.
	 */
	public function widget( $args, $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		/** This filter is documented in wp-includes/widgets/class-wp-widget-pages.php */
		$title = apply_filters( 'widget_title', $title, $instance, $this->id_base );

		echo wp_kses_post( $args['before_widget'] );
		if ( '' !== $title ) {
			echo wp_kses_post( $args['before_title'] ) . esc_html( $title ) . wp_kses_post( $args['after_title'] );
		}
		echo wp_kses( homipol_box_html( isset( $instance['theme'] ) ? $instance['theme'] : 'auto' ), homipol_box_kses() );
		echo wp_kses_post( $args['after_widget'] );
	}

	/**
	 * Settings form in the admin.
	 *
	 * @param array $instance Saved settings.
	 * @return string
	 */
	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? $instance['title'] : '';
		$theme = homipol_sanitize_theme( isset( $instance['theme'] ) ? $instance['theme'] : 'auto' );
		$looks = array(
			'auto'  => __( 'Match the page', 'homipol' ),
			'light' => __( 'Always light', 'homipol' ),
			'dark'  => __( 'Always dark', 'homipol' ),
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title (optional):', 'homipol' ); ?></label>
			<input class="widefat" type="text" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'theme' ) ); ?>"><?php esc_html_e( 'Look of the search box:', 'homipol' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'theme' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'theme' ) ); ?>">
				<?php foreach ( $looks as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $theme, $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
		return '';
	}

	/**
	 * Saves the settings.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return array(
			'title' => sanitize_text_field( isset( $new_instance['title'] ) ? $new_instance['title'] : '' ),
			'theme' => homipol_sanitize_theme( isset( $new_instance['theme'] ) ? $new_instance['theme'] : 'auto' ),
		);
	}
}
