<?php
/**
 * Wrapper view for the "Add New Task" screen: centered shadcn-style card.
 *
 * @package SmartTaskManager
 *
 * @var array<string,string> $statuses Status value => label map.
 * @var bool                 $error    Whether the last submission failed validation.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap stm-wrap stm-create">
    <div class="stm-create__viewport">
        <div class="stm-create__card">
            <div class="stm-create__header">
                <h1 class="stm-create__title"><?php esc_html_e( 'Add New Task', 'smart-task-manager' ); ?></h1>
                <p class="stm-create__desc"><?php esc_html_e( 'Create a task and drop it straight onto the board.', 'smart-task-manager' ); ?></p>
            </div>

            <?php if ( $error ) : ?>
                <div class="stm-alert stm-alert--error" role="alert">
                    <?php esc_html_e( 'Please enter a task title and choose a valid status.', 'smart-task-manager' ); ?>
                </div>
            <?php endif; ?>

            <?php require STM_PLUGIN_DIR . 'templates/partials/task-form.php'; ?>
        </div>
    </div>
</div>
