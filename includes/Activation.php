<?php
/**
 * Runs on plugin activation.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager;

use SmartTaskManager\Cpt\TaskPostTypeServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Activation callback registered via register_activation_hook().
 */
class Activation {

    /**
     * Registers the CPT so its rewrite rules exist, then flushes them.
     */
    public static function activate() {
        TaskPostTypeServiceProvider::register_post_type();
        flush_rewrite_rules();
    }
}
