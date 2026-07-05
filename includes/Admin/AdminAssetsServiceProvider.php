<?php
/**
 * Enqueues admin-only assets for the Task Manager screens.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Admin;

use SmartTaskManager\Ajax\TaskCreateAjaxHandler;
use SmartTaskManager\Ajax\TaskDeleteAjaxHandler;
use SmartTaskManager\Ajax\TaskStatusAjaxHandler;
use SmartTaskManager\Ajax\TaskUpdateAjaxHandler;
use SmartTaskManager\Illuminate\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Loads the shared stylesheet on both plugin screens and the kanban script
 * (with its localized STM_Data) only on the board.
 */
class AdminAssetsServiceProvider extends ServiceProvider {

    /**
     * {@inheritDoc}
     */
    public function register() {
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
    }

    /**
     * Enqueues assets when the current screen is one of the plugin's pages.
     *
     * @param string $hook_suffix Current admin page hook suffix.
     */
    public function enqueue( $hook_suffix ) {
        $hooks = AdminMenuServiceProvider::hooks();

        if ( ! in_array( $hook_suffix, $hooks, true ) ) {
            return;
        }

        wp_enqueue_style(
            'stm-admin',
            STM_PLUGIN_URL . 'assets/css/stm-admin.css',
            array(),
            STM_VERSION
        );

        // Loaded in the head (not the footer) so the saved theme is applied
        // before the page paints, avoiding a flash of the wrong theme.
        wp_enqueue_script(
            'stm-theme',
            STM_PLUGIN_URL . 'assets/js/stm-theme.js',
            array(),
            STM_VERSION,
            false
        );

        if ( isset( $hooks['list'] ) && $hook_suffix === $hooks['list'] ) {
            wp_enqueue_script(
                'stm-kanban',
                STM_PLUGIN_URL . 'assets/js/stm-kanban.js',
                array(),
                STM_VERSION,
                true
            );

            wp_localize_script(
                'stm-kanban',
                'STM_Data',
                array(
                    'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
                    'action'        => TaskStatusAjaxHandler::AJAX_ACTION,
                    'nonce'         => wp_create_nonce( TaskStatusAjaxHandler::NONCE_ACTION ),
                    'deleteAction'  => TaskDeleteAjaxHandler::AJAX_ACTION,
                    'createAction'  => TaskCreateAjaxHandler::AJAX_ACTION,
                    'updateAction'  => TaskUpdateAjaxHandler::AJAX_ACTION,
                    'emptyLabel'    => __( 'No tasks here yet', 'smart-task-manager' ),
                    'moveError'     => __( 'Could not move task. Please try again.', 'smart-task-manager' ),
                    'deleteConfirm' => __( 'Delete this task?', 'smart-task-manager' ),
                    'deleted'       => __( 'Task deleted.', 'smart-task-manager' ),
                    'deleteError'   => __( 'Could not delete task. Please try again.', 'smart-task-manager' ),
                    'created'       => __( 'Task created successfully.', 'smart-task-manager' ),
                    'createError'   => __( 'Could not create task. Please try again.', 'smart-task-manager' ),
                    'updated'       => __( 'Task updated.', 'smart-task-manager' ),
                    'updateError'   => __( 'Could not update task. Please try again.', 'smart-task-manager' ),
                    'deleteLabel'   => __( 'Delete task', 'smart-task-manager' ),
                    'editLabel'     => __( 'Edit task', 'smart-task-manager' ),
                    'titleCreate'   => __( 'Add New Task', 'smart-task-manager' ),
                    'titleEdit'     => __( 'Edit Task', 'smart-task-manager' ),
                    'submitCreate'  => __( 'Create Task', 'smart-task-manager' ),
                    'submitEdit'    => __( 'Save Changes', 'smart-task-manager' ),
                    'flash'      => isset( $_GET['stm_created'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
                        ? __( 'Task created successfully.', 'smart-task-manager' )
                        : '',
                )
            );
        }
    }
}
