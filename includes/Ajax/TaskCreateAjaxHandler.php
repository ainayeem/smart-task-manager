<?php
/**
 * Handles the "create task" AJAX endpoint (board modal).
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
 * Creates a task from the board's "New Task" modal and returns it as JSON so
 * the browser can render its card without a page reload.
 */
class TaskCreateAjaxHandler {

    const CAPABILITY   = 'edit_posts';
    const NONCE_ACTION = 'stm_kanban_nonce';
    const AJAX_ACTION  = 'stm_create_task';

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
     * Validates the request, creates the task, and responds JSON.
     */
    public function handle() {
        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'smart-task-manager' ) ), 403 );
        }

        $title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
        $status      = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : TaskStatus::PENDING;
        $description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

        if ( '' === $title || ! TaskStatus::is_valid( $status ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid request.', 'smart-task-manager' ) ), 400 );
        }

        $task_id = $this->repository->create( $title, $status, $description );

        if ( 0 === $task_id ) {
            wp_send_json_error( array( 'message' => __( 'Could not create task.', 'smart-task-manager' ) ), 500 );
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
