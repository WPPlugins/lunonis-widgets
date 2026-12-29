<?php
/**
 * Remove the plugin's data on uninstall.
 *
 * @package LunonisWidgets
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'lunonis_widgets_options' );
delete_option( 'widget_lunonis_widgets_moon' );
delete_option( 'widget_lunonis_widgets_birth_chart' );
delete_option( 'widget_lunonis_widgets_compatibility' );
