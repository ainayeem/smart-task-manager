<?php
/**
 * Create-task form (shadcn-style fields). Rendered inside .stm-create__card.
 *
 * @package SmartTaskManager
 *
 * @var array<string,string> $statuses Status value => label map.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<form method="post" action="" class="stm-form">
    <?php wp_nonce_field( 'stm_task_nonce', 'stm_task_nonce_field' ); ?>

    <div class="stm-field">
        <label class="stm-field__label" for="stm-task-title"><?php esc_html_e( 'Task Title', 'smart-task-manager' ); ?></label>
        <input
            type="text"
            id="stm-task-title"
            name="stm_task_title"
            class="stm-input"
            placeholder="<?php esc_attr_e( 'e.g. Draft the launch email', 'smart-task-manager' ); ?>"
            autocomplete="off"
            required="required"
        />
    </div>

    <div class="stm-field">
        <label class="stm-field__label" for="stm-task-desc"><?php esc_html_e( 'Description', 'smart-task-manager' ); ?></label>
        <textarea
            id="stm-task-desc"
            name="stm_task_desc"
            class="stm-input stm-textarea"
            rows="4"
            placeholder="<?php esc_attr_e( 'Optional details about the task', 'smart-task-manager' ); ?>"
        ></textarea>
    </div>

    <div class="stm-field">
        <label class="stm-field__label" for="stm-task-status"><?php esc_html_e( 'Status', 'smart-task-manager' ); ?></label>
        <select id="stm-task-status" name="stm_task_status" class="stm-input stm-select">
            <?php foreach ( $statuses as $value => $label ) : ?>
                <option value="<?php echo esc_attr( $value ); ?>">
                    <?php echo esc_html( $label ); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="stm-form__actions">
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=' . \SmartTaskManager\Admin\TaskListPage::SLUG ) ); ?>" class="stm-btn stm-btn--outline">
            <?php esc_html_e( 'Cancel', 'smart-task-manager' ); ?>
        </a>
        <button type="submit" name="stm_submit" class="stm-btn stm-btn--primary">
            <?php esc_html_e( 'Create Task', 'smart-task-manager' ); ?>
        </button>
    </div>
</form>
