<?php
/**
 * Registers the plugin's admin-ajax endpoints.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Ajax;

use SmartTaskManager\Illuminate\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Wires every AJAX handler to its wp_ajax_{action} hook.
 */
class AjaxServiceProvider extends ServiceProvider {

    /**
     * {@inheritDoc}
     */
    public function register() {
        $status_handler = new TaskStatusAjaxHandler();

        add_action(
            'wp_ajax_' . TaskStatusAjaxHandler::AJAX_ACTION,
            array( $status_handler, 'handle' )
        );

        $delete_handler = new TaskDeleteAjaxHandler();

        add_action(
            'wp_ajax_' . TaskDeleteAjaxHandler::AJAX_ACTION,
            array( $delete_handler, 'handle' )
        );

        $create_handler = new TaskCreateAjaxHandler();

        add_action(
            'wp_ajax_' . TaskCreateAjaxHandler::AJAX_ACTION,
            array( $create_handler, 'handle' )
        );

        $update_handler = new TaskUpdateAjaxHandler();

        add_action(
            'wp_ajax_' . TaskUpdateAjaxHandler::AJAX_ACTION,
            array( $update_handler, 'handle' )
        );
    }
}
