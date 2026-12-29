<?php
/**
 * Settings page: the credit link (off by default) and the button (shown by default).
 *
 * @package LunonisWidgets
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'lunonis_widgets_menu' );
add_action( 'admin_init', 'lunonis_widgets_register_settings' );
add_filter( 'plugin_action_links_' . plugin_basename( LUNONIS_WIDGETS_FILE ), 'lunonis_widgets_action_links' );

/** Settings, Lunonis Widgets. */
function lunonis_widgets_menu() {
	add_options_page( __( 'Lunonis Widgets', 'lunonis-widgets' ), __( 'Lunonis Widgets', 'lunonis-widgets' ), 'manage_options', 'lunonis-widgets', 'lunonis_widgets_settings_page' );
}

/**
 * A Settings link on the Plugins screen.
 *
 * @param string[] $links Existing links.
 * @return string[]
 */
function lunonis_widgets_action_links( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=lunonis-widgets' ) ) . '">' . esc_html__( 'Settings', 'lunonis-widgets' ) . '</a>' );
	return $links;
}

/** One option with both settings. */
function lunonis_widgets_register_settings() {
	register_setting(
		'lunonis_widgets',
		'lunonis_widgets_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'lunonis_widgets_sanitize_options',
			'default'           => array(),
		)
	);
}

/**
 * Keep the two switches only.
 *
 * @param mixed $input Raw form values.
 * @return array{credit:int,hide_button:int}
 */
function lunonis_widgets_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();
	return array(
		'credit'      => empty( $input['credit'] ) ? 0 : 1,
		'hide_button' => empty( $input['hide_button'] ) ? 0 : 1,
	);
}

/** The settings page. */
function lunonis_widgets_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$rows = array(
		'credit'      => array(
			__( 'Credit link', 'lunonis-widgets' ),
			__( 'Show a small "Lunonis" or "Synastia" link inside each widget', 'lunonis-widgets' ),
			__( 'Off by default. The widgets work the same either way. The link is marked nofollow.', 'lunonis-widgets' ),
		),
		'hide_button' => array(
			__( 'Button', 'lunonis-widgets' ),
			__( 'Hide the button under the result', 'lunonis-widgets' ),
			__( 'After a visitor gets a result, the Birth Chart and Compatibility widgets show a button that opens the free full result on lunonis.com or synastia.com in a new tab. Hide it if you do not want a link that leaves your site. The result itself stays.', 'lunonis-widgets' ),
		),
	);
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php settings_fields( 'lunonis_widgets' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $rows as $name => $row ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $row[0] ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="lunonis_widgets_options[<?php echo esc_attr( $name ); ?>]" value="1" <?php checked( lunonis_widgets_option( $name ) ); ?> />
								<?php echo esc_html( $row[1] ); ?>
							</label>
							<p class="description"><?php echo esc_html( $row[2] ); ?></p>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'How to add a widget', 'lunonis-widgets' ); ?></h2>
		<p><?php esc_html_e( 'Use the Moon Today, Birth Chart or Compatibility block, the widgets of the same names, or a shortcode:', 'lunonis-widgets' ); ?></p>
		<?php foreach ( lunonis_widgets_all() as $widget ) : ?>
			<p><code>[<?php echo esc_html( $widget['shortcode'] ); ?> lang="auto" size="small" theme="light"]</code></p>
		<?php endforeach; ?>
		<h2><?php esc_html_e( 'What your visitors\' browsers load', 'lunonis-widgets' ); ?></h2>
		<p><?php esc_html_e( 'The widgets are drawn by scripts from lunonis.com (Moon Today, Birth Chart) and synastia.com (Compatibility), only on pages that show them. Birth dates are used in the visitor\'s browser and are not sent anywhere unless the visitor presses the button.', 'lunonis-widgets' ); ?></p>
		<p>
			<a href="https://lunonis.com/privacy"><?php esc_html_e( 'Lunonis privacy policy', 'lunonis-widgets' ); ?></a> |
			<a href="https://lunonis.com/terms"><?php esc_html_e( 'Lunonis terms', 'lunonis-widgets' ); ?></a> |
			<a href="https://synastia.com/privacy"><?php esc_html_e( 'Synastia privacy policy', 'lunonis-widgets' ); ?></a> |
			<a href="https://synastia.com/terms"><?php esc_html_e( 'Synastia terms', 'lunonis-widgets' ); ?></a>
		</p>
	</div>
	<?php
}
