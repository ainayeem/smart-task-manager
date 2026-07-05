<?php
/**
 * Renders the "Task Manager" kanban board of all tasks.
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
 * Top-level page: a kanban board with one column per task status. Cards are
 * dragged between columns; the drop is persisted via TaskStatusAjaxHandler.
 */
class TaskListPage {

    const CAPABILITY = 'edit_posts';
    const SLUG       = 'stm-task-manager';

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
     * Renders the kanban board, grouping tasks into a column per status.
     */
    public function render() {
        if ( ! current_user_can( self::CAPABILITY ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'smart-task-manager' ) );
        }

        $statuses = TaskStatus::all();
        $columns  = $this->group_by_status( $this->repository->get_all(), $statuses );
        $created  = isset( $_GET['stm_created'] );

        require STM_PLUGIN_DIR . 'templates/partials/task-list-page.php';
    }

    /**
     * Buckets tasks into one list per status, preserving column order.
     *
     * @param \SmartTaskManager\Models\Task[] $tasks    All tasks.
     * @param array<string,string>            $statuses Status value => label map.
     * @return array<string,\SmartTaskManager\Models\Task[]> Status value => tasks.
     */
    private function group_by_status( array $tasks, array $statuses ) {
        $columns = array();

        foreach ( array_keys( $statuses ) as $status ) {
            $columns[ $status ] = array();
        }

        foreach ( $tasks as $task ) {
            if ( ! isset( $columns[ $task->status ] ) ) {
                $columns[ $task->status ] = array();
            }

            $columns[ $task->status ][] = $task;
        }

        return $columns;
    }
}
