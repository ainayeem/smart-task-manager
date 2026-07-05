<?php
/**
 * Renders the "Add New Task" admin page and handles its form submission.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Admin;

use SmartTaskManager\Repositories\TaskRepository;
use SmartTaskManager\Utils\TaskStatus;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Create-task screen. On success it redirects to the Task List (kanban) page.
 */
class CreateTaskPage {

    const CAPABILITY = 'edit_posts';
    const SLUG       = 'stm-add-task';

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
     * Renders the create-task form. Assumes maybe_handle_submission() already
     * ran (on "load-{$hook}"), before any output was sent.
     */
    public function render() {
        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'smart-task-manager' ) );
        }

        $statuses = TaskStatus::all();
        $error    = isset( $_GET['stm_error'] );

        require STM_PLUGIN_DIR . 'templates/partials/create-task-page.php';
    }

    /**
     * Processes the create-task form when submitted. Must run before any HTML
     * output (on "load-{$hook}"), since a successful submission redirects.
     */
    public function maybe_handle_submission() {
        if ( ! isset( $_POST['stm_submit'] ) ) {
            return;
        }

        check_admin_referer( 'stm_task_nonce', 'stm_task_nonce_field' );

        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_die( esc_html__( 'You do not have permission to perform this action.', 'smart-task-manager' ) );
        }

        $title       = isset( $_POST['stm_task_title'] ) ? sanitize_text_field( wp_unslash( $_POST['stm_task_title'] ) ) : '';
        $status      = isset( $_POST['stm_task_status'] ) ? sanitize_key( wp_unslash( $_POST['stm_task_status'] ) ) : TaskStatus::PENDING;
        $description = isset( $_POST['stm_task_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['stm_task_desc'] ) ) : '';

        if ( '' === $title || ! TaskStatus::is_valid( $status ) ) {
            $this->redirect( self::SLUG, array( 'stm_error' => '1' ) );
        }

        $this->repository->create( $title, $status, $description );

        $this->redirect( TaskListPage::SLUG, array( 'stm_created' => '1' ) );
    }

    /**
     * Redirects to an admin page slug with the given query args and exits.
     *
     * @param string               $slug       Target admin page slug.
     * @param array<string,string> $query_args Extra query args to append.
     */
    private function redirect( $slug, array $query_args ) {
        $url = add_query_arg( $query_args, admin_url( 'admin.php?page=' . $slug ) );

        wp_safe_redirect( $url );
        exit;
    }
}
