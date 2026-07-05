<?php
/**
 * Kanban board: one column per status, each holding draggable task cards.
 *
 * @package SmartTaskManager
 *
 * @var array<string,string>                          $statuses Status value => label map.
 * @var array<string,\SmartTaskManager\Models\Task[]> $columns  Status value => tasks in that column.
 */

use SmartTaskManager\Utils\TaskStatus;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="stm-board" id="stm-board-root">
    <?php foreach ( $columns as $status => $tasks ) : ?>
        <section class="stm-column stm-column--<?php echo esc_attr( $status ); ?>" data-status="<?php echo esc_attr( $status ); ?>">
            <h2 class="stm-column__title">
                <span class="stm-column__dot" aria-hidden="true"></span>
                <?php echo esc_html( TaskStatus::label( $status ) ); ?>
                <span class="stm-column__count"><?php echo esc_html( count( $tasks ) ); ?></span>
            </h2>

            <div class="stm-column__list">
                <?php if ( empty( $tasks ) ) : ?>
                    <p class="stm-column__empty"><?php esc_html_e( 'No tasks here yet', 'smart-task-manager' ); ?></p>
                <?php else : ?>
                    <?php foreach ( $tasks as $task ) : ?>
                        <div
                            class="stm-card"
                            draggable="true"
                            data-task-id="<?php echo esc_attr( $task->id ); ?>"
                            data-status="<?php echo esc_attr( $task->status ); ?>"
                        >
                            <div class="stm-card__body">
                                <span class="stm-card__title"><?php echo esc_html( $task->title ); ?></span>
                                <?php if ( '' !== trim( (string) $task->description ) ) : ?>
                                    <p class="stm-card__desc"><?php echo esc_html( $task->description ); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="stm-card__actions">
                                <button
                                    type="button"
                                    class="stm-card__edit"
                                    draggable="false"
                                    data-task-id="<?php echo esc_attr( $task->id ); ?>"
                                    aria-label="<?php esc_attr_e( 'Edit task', 'smart-task-manager' ); ?>"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
                                </button>
                                <button
                                    type="button"
                                    class="stm-card__delete"
                                    draggable="false"
                                    data-task-id="<?php echo esc_attr( $task->id ); ?>"
                                    aria-label="<?php esc_attr_e( 'Delete task', 'smart-task-manager' ); ?>"
                                >
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m2 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path><path d="M10 11v6M14 11v6"></path></svg>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
