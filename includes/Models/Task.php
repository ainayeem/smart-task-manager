<?php
/**
 * Plain task data object.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Models;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Represents a single task. Properties only - no query logic.
 */
class Task {

    /**
     * Post ID backing this task.
     *
     * @var int
     */
    public $id;

    /**
     * Task title.
     *
     * @var string
     */
    public $title;

    /**
     * Task status - one of SmartTaskManager\Utils\TaskStatus::PENDING|COMPLETED.
     *
     * @var string
     */
    public $status;

    /**
     * Task description (post content).
     *
     * @var string
     */
    public $description;

    /**
     * @param int    $id          Post ID.
     * @param string $title       Task title.
     * @param string $status      Task status.
     * @param string $description Task description.
     */
    public function __construct( $id, $title, $status, $description = '' ) {
        $this->id          = $id;
        $this->title       = $title;
        $this->status      = $status;
        $this->description = $description;
    }
}
