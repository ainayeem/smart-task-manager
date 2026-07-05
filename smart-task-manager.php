<?php
/**
 * Plugin Name:       Smart Task Manager
 * Plugin URI:        https://example.com/smart-task-manager
 * Description:       Adds a "Task Manager" admin page to create and track simple tasks (Pending/Completed).
 * Version:           1.11.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Ashikul Islam Nayeem
 * Author URI:        https://ainayeem.is-a.dev
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       smart-task-manager
 * Domain Path:       /languages
 *
 * @package SmartTaskManager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'STM_VERSION', '1.11.0' );
define( 'STM_PLUGIN_FILE', __FILE__ );
define( 'STM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'STM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

if ( file_exists( STM_PLUGIN_DIR . 'vendor/autoload.php' ) ) {
    require STM_PLUGIN_DIR . 'vendor/autoload.php';
}

register_activation_hook( __FILE__, array( 'SmartTaskManager\\Activation', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'SmartTaskManager\\Deactivation', 'deactivate' ) );

/**
 * Boots the plugin once all active plugins are loaded.
 */
function stm_boot() {
    $plugin = new SmartTaskManager\Plugin();
    $plugin->boot();
}
add_action( 'plugins_loaded', 'stm_boot' );
