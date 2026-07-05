<?php
/**
 * Handles the "update task" AJAX endpoint (board edit modal).
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Ajax;

use SmartTaskManager\Repositories\TaskRepository;
use SmartTaskManager\Utils\TaskStatus;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Updates an existing task from the board's edit modal and returns it as JSON.
 */
class TaskUpdateAjaxHandler {

    const CAPABILITY   = 'edit_posts';
    const NONCE_ACTION = 'stm_kanban_nonce';
    const AJAX_ACTION  = 'stm_update_task';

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
     * Validates the request, updates the task, and responds JSON.
     */
    public function handle() {
        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'smart-task-manager' ) ), 403 );
        }

        $task_id     = isset( $_POST['task_id'] ) ? absint( wp_unslash( $_POST['task_id'] ) ) : 0;
        $title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
        $status      = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
        $description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

        if ( 0 === $task_id || '' === $title || ! TaskStatus::is_valid( $status ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid request.', 'smart-task-manager' ) ), 400 );
        }

        if ( ! $this->repository->update( $task_id, $title, $status, $description ) ) {
            wp_send_json_error( array( 'message' => __( 'Task not found.', 'smart-task-manager' ) ), 404 );
        }

        wp_send_json_success(
            array(
                'id'          => $task_id,
                'title'       => $title,
                'status'      => $status,
                'description' => $description,
            )
        );
    }
}
