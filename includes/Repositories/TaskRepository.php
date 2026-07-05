<?php
/**
 * Data access for the stm_task custom post type.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Repositories;

use SmartTaskManager\Models\Task;
use SmartTaskManager\Utils\TaskStatus;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Only place in the plugin that talks to wp_insert_post() / WP_Query for tasks.
 */
class TaskRepository {

    /**
     * Meta key used to store a task's status.
     *
     * @var string
     */
    const STATUS_META_KEY = '_stm_status';

    /**
     * Creates a new task post.
     *
     * @param string $title       Task title.
     * @param string $status      Task status.
     * @param string $description Optional task description (stored as content).
     * @return int Post ID on success, 0 on failure.
     */
    public function create( $title, $status, $description = '' ) {
        $post_id = wp_insert_post(
            array(
                'post_type'    => 'stm_task',
                'post_title'   => $title,
                'post_content' => $description,
                'post_status'  => 'publish',
            ),
            true
        );

        if ( is_wp_error( $post_id ) ) {
            return 0;
        }

        update_post_meta( $post_id, self::STATUS_META_KEY, $status );

        return $post_id;
    }

    /**
     * Persists the order (priority) and status of a single column of tasks.
     *
     * Each id is written a sequential menu_order matching its position in the
     * list and stamped with the column's status - so this covers both an
     * in-column reorder and a card dragged in from another column.
     *
     * @param int[]  $ordered_ids Task post IDs in their new top-to-bottom order.
     * @param string $status      Status shared by every task in the column.
     * @return bool True once processed.
     */
    public function update_order( array $ordered_ids, $status ) {
        $position = 0;

        foreach ( $ordered_ids as $id ) {
            if ( 'stm_task' !== get_post_type( $id ) ) {
                continue;
            }

            wp_update_post(
                array(
                    'ID'         => $id,
                    'menu_order' => $position,
                )
            );

            update_post_meta( $id, self::STATUS_META_KEY, $status );

            ++$position;
        }

        return true;
    }

    /**
     * Updates an existing task's title, description, and status.
     *
     * @param int    $id          Task post ID.
     * @param string $title       New title.
     * @param string $status      New status.
     * @param string $description New description.
     * @return bool True when a matching task was updated, false otherwise.
     */
    public function update( $id, $title, $status, $description = '' ) {
        if ( 'stm_task' !== get_post_type( $id ) ) {
            return false;
        }

        $result = wp_update_post(
            array(
                'ID'           => $id,
                'post_title'   => $title,
                'post_content' => $description,
            ),
            true
        );

        if ( is_wp_error( $result ) ) {
            return false;
        }

        update_post_meta( $id, self::STATUS_META_KEY, $status );

        return true;
    }

    /**
     * Permanently deletes a task.
     *
     * @param int $id Task post ID.
     * @return bool True when a matching task was deleted, false otherwise.
     */
    public function delete( $id ) {
        if ( 'stm_task' !== get_post_type( $id ) ) {
            return false;
        }

        return (bool) wp_delete_post( $id, true );
    }

    /**
     * Returns every task, newest first.
     *
     * @return Task[]
     */
    public function get_all() {
        $query = new \WP_Query(
            array(
                'post_type'      => 'stm_task',
                'posts_per_page' => -1,
                'orderby'        => array(
                    'menu_order' => 'ASC',
                    'date'       => 'DESC',
                ),
                'post_status'    => 'publish',
                'no_found_rows'  => true,
            )
        );

        $tasks = array();

        foreach ( $query->posts as $post ) {
            $status  = get_post_meta( $post->ID, self::STATUS_META_KEY, true );
            $tasks[] = new Task(
                $post->ID,
                $post->post_title,
                $status ? $status : TaskStatus::PENDING,
                $post->post_content
            );
        }

        return $tasks;
    }
}
