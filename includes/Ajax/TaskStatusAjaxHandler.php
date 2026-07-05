<?php
/**
 * Handles the "move task between columns" AJAX endpoint.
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
 * Persists a task's new status when a kanban card is dropped in another column.
 */
class TaskStatusAjaxHandler {

    const CAPABILITY   = 'edit_posts';
    const NONCE_ACTION = 'stm_kanban_nonce';
    const AJAX_ACTION  = 'stm_reorder_tasks';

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
     * Validates the request, persists the column's order + status, responds JSON.
     *
     * Expects: status (string) and ids[] (ordered task IDs of that column).
     */
    public function handle() {
        check_ajax_referer( self::NONCE_ACTION, 'nonce' );

        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_send_json_error( array( 'message' => __( 'Permission denied.', 'smart-task-manager' ) ), 403 );
        }

        $status  = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
        $raw_ids = isset( $_POST['ids'] ) ? (array) wp_unslash( $_POST['ids'] ) : array();
        $ids     = array_values( array_filter( array_map( 'absint', $raw_ids ) ) );

        if ( ! TaskStatus::is_valid( $status ) || empty( $ids ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid request.', 'smart-task-manager' ) ), 400 );
        }

        $this->repository->update_order( $ids, $status );

        wp_send_json_success(
            array(
                'status' => $status,
                'ids'    => $ids,
            )
        );
    }
}
