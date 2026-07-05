<?php
/**
 * Fires on plugin uninstall (delete). Removes all stm_task posts and their meta.
 *
 * @package SmartTaskManager
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

$stm_task_query = new WP_Query(
    array(
        'post_type'      => 'stm_task',
        'posts_per_page' => -1,
        'post_status'    => 'any',
        'fields'         => 'ids',
        'no_found_rows'  => true,
    )
);

foreach ( $stm_task_query->posts as $stm_task_id ) {
    wp_delete_post( $stm_task_id, true );
}
