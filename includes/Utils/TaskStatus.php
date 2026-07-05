<?php
/**
 * Task status constants and labels.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Single source of truth for the allowed task status values.
 *
 * Contains no WordPress hook/DB calls - pure calculation/lookup helper.
 */
class TaskStatus {

    const PENDING   = 'pending';
    const COMPLETED = 'completed';

    /**
     * Returns all valid statuses mapped to their translated label.
     *
     * @return array<string,string>
     */
    public static function all() {
        return array(
            self::PENDING   => __( 'Pending', 'smart-task-manager' ),
            self::COMPLETED => __( 'Completed', 'smart-task-manager' ),
        );
    }

    /**
     * Whether the given raw status value is one of the allowed statuses.
     *
     * @param string $status Raw status value.
     * @return bool
     */
    public static function is_valid( $status ) {
        return array_key_exists( $status, self::all() );
    }

    /**
     * Translated label for a given status value.
     *
     * @param string $status Raw status value.
     * @return string
     */
    public static function label( $status ) {
        $statuses = self::all();

        return isset( $statuses[ $status ] ) ? $statuses[ $status ] : ucfirst( $status );
    }
}
