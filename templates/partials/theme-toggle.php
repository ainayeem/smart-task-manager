<?php
/**
 * Light/dark theme toggle button. Wired by stm-theme.js.
 *
 * @package SmartTaskManager
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<button type="button" id="stm-theme-toggle" class="stm-theme-toggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'smart-task-manager' ); ?>">
    <span class="stm-theme-toggle__moon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path></svg>
    </span>
    <span class="stm-theme-toggle__sun" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path></svg>
    </span>
</button>
