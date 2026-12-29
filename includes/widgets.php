<?php
/**
 * Classic widgets, one class for the three.
 *
 * @package LunonisWidgets
 */

defined( 'ABSPATH' ) || exit;

/** A classic widget that shows one of the boxes. */
class Lunonis_Widgets_Classic extends WP_Widget {

	/**
	 * Which box: a key of lunonis_widgets_all().
	 *
	 * @var string
	 */
	private $box;

	/**
	 * Set up one widget.
	 *
	 * @param string $box Widget id.
	 */
	public function __construct( $box ) {
		$this->box = $box;
		$label     = lunonis_widgets_label( $box );
		parent::__construct( 'lunonis_widgets_' . str_replace( '-', '_', $box ), $label[0] . ' (Lunonis)', array( 'description' => $label[1] ) );
	}

	/**
	 * Front end.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Saved values.
	 */
	public function widget( $args, $instance ) {
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme's sidebar markup.
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( $instance['title'] ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme's sidebar markup.
		}
		echo lunonis_widgets_render( $this->box, $instance ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside.
		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Theme's sidebar markup.
	}

	/**
	 * Clean the form's values.
	 *
	 * @param array $new_instance Submitted values.
	 * @param array $old_instance Previous values.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		return lunonis_widgets_clean_atts( $new_instance ) + array( 'title' => isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '' );
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Saved values.
	 */
	public function form( $instance ) {
		$a         = lunonis_widgets_clean_atts( $instance );
		$languages = array_intersect_key( lunonis_widgets_languages(), lunonis_widgets_all()[ $this->box ]['links'] );
		$fields    = array(
			'lang'  => array( __( 'Language:', 'lunonis-widgets' ), array( 'auto' => __( 'Same as the site', 'lunonis-widgets' ) ) + $languages ),
			'size'  => array(
				__( 'Size:', 'lunonis-widgets' ),
				array(
					'small' => __( 'Small', 'lunonis-widgets' ),
					'wide'  => __( 'Wide', 'lunonis-widgets' ),
				),
			),
			'theme' => array(
				__( 'Theme:', 'lunonis-widgets' ),
				array(
					'light' => __( 'Light', 'lunonis-widgets' ),
					'dark'  => __( 'Dark', 'lunonis-widgets' ),
				),
			),
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'lunonis-widgets' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( isset( $instance['title'] ) ? $instance['title'] : '' ); ?>" />
		</p>
		<?php foreach ( $fields as $key => $field ) : ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"><?php echo esc_html( $field[0] ); ?></label>
				<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>">
					<?php foreach ( $field[1] as $value => $name ) : ?>
						<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $a[ $key ], $value ); ?>><?php echo esc_html( $name ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<?php
		endforeach;
	}
}

/** Register the three classic widgets. */
function lunonis_widgets_register_widgets() {
	foreach ( array_keys( lunonis_widgets_all() ) as $id ) {
		register_widget( new Lunonis_Widgets_Classic( $id ) );
	}
}
