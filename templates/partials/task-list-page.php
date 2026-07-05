<?php
/**
 * Wrapper view for the Task Manager kanban board.
 *
 * @package SmartTaskManager
 *
 * @var array<string,string>                          $statuses Status value => label map.
 * @var array<string,\SmartTaskManager\Models\Task[]> $columns  Status value => tasks in that column.
 * @var bool                                          $created  Whether a task was just created.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div class="wrap stm-wrap">
    <div class="stm-header">
        <div class="stm-header__titles">
            <h1 class="stm-header__title"><?php esc_html_e( 'Task Manager', 'smart-task-manager' ); ?></h1>
            <p class="stm-header__subtitle"><?php esc_html_e( 'Drag a task between columns to change its status.', 'smart-task-manager' ); ?></p>
        </div>
        <div class="stm-header__actions">
            <?php require STM_PLUGIN_DIR . 'templates/partials/theme-toggle.php'; ?>
            <button type="button" id="stm-new-task" class="stm-btn stm-btn--primary">
                <span class="stm-btn__icon" aria-hidden="true">+</span>
                <?php esc_html_e( 'New Task', 'smart-task-manager' ); ?>
            </button>
        </div>
    </div>

    <?php require STM_PLUGIN_DIR . 'templates/partials/kanban-board.php'; ?>

    <?php require STM_PLUGIN_DIR . 'templates/partials/task-modal.php'; ?>
</div>
