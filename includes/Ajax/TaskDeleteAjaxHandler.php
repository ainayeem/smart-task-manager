<?php
/**
 * Handles the "delete task" AJAX endpoint.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Ajax;

use SmartTaskManager\Repositories\TaskRepository;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Permanently deletes a task when its card delete button is clicked.
 */
class TaskDeleteAjaxHandler {

    const CAPABILITY   = 'edit_posts';
    const NONCE_ACTION = 'stm_kanban_nonce';
    const AJAX_ACTION  = 'stm_delete_task';

    /**
     * Task data access.
     *
     * @var TaskRepository
     */
    private $repository;

    public function __construct() {
        $this->repository = new TaskRepository();
    }

    /**
     * Validates the request, deletes the task, and responds JSON.
     */
    public function handle() {
        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'smart-task-manager' ) ), 403 );
        }

        $task_id = isset( $_POST['task_id'] ) ? absint( wp_unslash( $_POST['task_id'] ) ) : 0;

        if ( 0 === $task_id ) {
            wp_send_json_error( array( 'message' => __( 'Invalid request.', 'smart-task-manager' ) ), 400 );
        }

        if ( ! $this->repository->delete( $task_id ) ) {
            wp_send_json_error( array( 'message' => __( 'Task not found.', 'smart-task-manager' ) ), 404 );
        }

        wp_send_json_success( array( 'task_id' => $task_id ) );
    }
}
