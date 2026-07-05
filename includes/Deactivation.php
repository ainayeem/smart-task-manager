<?php
/**
 * Runs on plugin deactivation.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Deactivation callback registered via register_deactivation_hook().
 */
class Deactivation {

    /**
     * Flushes rewrite rules so the removed post type's rules are cleared.
     */
    public static function deactivate() {
        flush_rewrite_rules();
    }
}
