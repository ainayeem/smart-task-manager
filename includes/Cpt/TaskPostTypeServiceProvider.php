<?php
/**
 * Registers the stm_task custom post type.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Cpt;

use SmartTaskManager\Illuminate\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * stm_task is a private, storage-only post type - it backs the custom
 * "Task Manager" admin page and has no front-end or default post-list UI.
 */
class TaskPostTypeServiceProvider extends ServiceProvider {

    /**
     * {@inheritDoc}
     */
    public function register() {
        add_action( 'init', array( self::class, 'register_post_type' ) );
    }

    /**
     * Registers the post type. Also called directly on plugin activation so
     * rewrite rules can be flushed immediately.
     */
    public static function register_post_type() {
        $labels = array(
            'name'          => __( 'Tasks', 'smart-task-manager' ),
            'singular_name' => __( 'Task', 'smart-task-manager' ),
        );

        register_post_type(
            'stm_task',
            array(
                'labels'          => $labels,
                'public'          => false,
                'show_ui'         => false,
                'show_in_menu'    => false,
                'show_in_rest'    => false,
                'supports'        => array( 'title' ),
                'capability_type' => 'post',
                'map_meta_cap'    => true,
            )
        );
    }
}
