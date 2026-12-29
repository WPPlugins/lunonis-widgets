<?php
/**
 * Plugin Name:       Moon Phase, Birth Chart and Compatibility Widgets by Lunonis
 * Plugin URI:        https://lunonis.com/widgets
 * Description:       Today's Moon, a birth chart form and a two-birthdays compatibility score for your site. Blocks, shortcodes and widgets, light or dark.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Lunonis
 * Author URI:        https://lunonis.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lunonis-widgets
 *
 * @package LunonisWidgets
 */

defined( 'ABSPATH' ) || exit;

define( 'LUNONIS_WIDGETS_VERSION', '1.0.0' );
define( 'LUNONIS_WIDGETS_FILE', __FILE__ );
define( 'LUNONIS_WIDGETS_DIR', plugin_dir_path( __FILE__ ) );
define( 'LUNONIS_WIDGETS_URL', plugin_dir_url( __FILE__ ) );

require_once LUNONIS_WIDGETS_DIR . 'includes/core.php';
require_once LUNONIS_WIDGETS_DIR . 'includes/settings.php';
require_once LUNONIS_WIDGETS_DIR . 'includes/widgets.php';

add_action( 'init', 'lunonis_widgets_register_shortcodes' );
add_action( 'init', 'lunonis_widgets_register_blocks' );
add_action( 'widgets_init', 'lunonis_widgets_register_widgets' );
