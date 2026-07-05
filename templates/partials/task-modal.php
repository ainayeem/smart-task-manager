<?php
/**
 * "New Task" modal for the board. Submitted via AJAX by stm-kanban.js.
 *
 * @package SmartTaskManager
 *
 * @var array<string,string> $statuses Status value => label map.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="stm-modal" id="stm-modal" hidden>
    <div class="stm-modal__overlay" data-stm-close></div>

    <div class="stm-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="stm-modal-title">
        <div class="stm-modal__head">
            <h2 class="stm-modal__title" id="stm-modal-title"><?php esc_html_e( 'Add New Task', 'smart-task-manager' ); ?></h2>
        </div>

        <form id="stm-create-form" class="stm-form">
            <div class="stm-field">
                <label class="stm-field__label" for="stm-modal-title-input"><?php esc_html_e( 'Task Title', 'smart-task-manager' ); ?></label>
                <input type="text" id="stm-modal-title-input" name="title" class="stm-input" placeholder="<?php esc_attr_e( 'e.g. Draft the launch email', 'smart-task-manager' ); ?>" autocomplete="off" required="required" />
            </div>

            <div class="stm-field">
                <label class="stm-field__label" for="stm-modal-desc"><?php esc_html_e( 'Description', 'smart-task-manager' ); ?></label>
                <textarea id="stm-modal-desc" name="description" class="stm-input stm-textarea" rows="4" placeholder="<?php esc_attr_e( 'Optional details about the task', 'smart-task-manager' ); ?>"></textarea>
            </div>

            <div class="stm-field">
                <label class="stm-field__label" for="stm-modal-status"><?php esc_html_e( 'Status', 'smart-task-manager' ); ?></label>
                <select id="stm-modal-status" name="status" class="stm-input stm-select">
                    <?php foreach ( $statuses as $value => $label ) : ?>
                        <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="stm-form__actions">
                <button type="button" class="stm-btn stm-btn--outline" data-stm-close><?php esc_html_e( 'Cancel', 'smart-task-manager' ); ?></button>
                <button type="submit" id="stm-modal-submit" class="stm-btn stm-btn--primary"><?php esc_html_e( 'Create Task', 'smart-task-manager' ); ?></button>
            </div>
        </form>
    </div>
</div>
