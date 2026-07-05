<?php
/**
 * Registers the "Task Manager" admin menu and its sub-pages.
 *
 * @package SmartTaskManager
 */

namespace SmartTaskManager\Admin;

use SmartTaskManager\Illuminate\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Adds the top-level "Task Manager" board plus the "Add New Task" sub-page.
 */
class AdminMenuServiceProvider extends ServiceProvider {

    /**
     * Admin page hook suffixes keyed by role ('list', 'create'). Populated in
     * add_menu() so AdminAssetsServiceProvider can scope assets to our screens.
     *
     * @var array<string,string>
     */
    private static $hooks = array();

    /**
     * {@inheritDoc}
     */
    public function register() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
    }

    /**
     * Page hook suffixes for the plugin's screens, keyed by role.
     *
     * @return array<string,string>
     */
    public static function hooks() {
        return self::$hooks;
    }

    /**
     * Registers the kanban board (top level) and the create-task sub-page.
     *
     * Submission handling is hooked to the create page's "load-{$hook}", which
     * fires before any HTML is sent - required because a successful submission
     * redirects via wp_safe_redirect().
     */
    public function add_menu() {
        $list_page   = new TaskListPage();
        $create_page = new CreateTaskPage();

        $list_hook = add_menu_page(
            __( 'Task Manager', 'smart-task-manager' ),
            __( 'Task Manager', 'smart-task-manager' ),
            TaskListPage::CAPABILITY,
            TaskListPage::SLUG,
            array( $list_page, 'render' ),
            'dashicons-list-view',
            26
        );

        // Relabels the auto-created first sub-item to "Board".
        add_submenu_page(
            TaskListPage::SLUG,
            __( 'Board', 'smart-task-manager' ),
            __( 'Board', 'smart-task-manager' ),
            TaskListPage::CAPABILITY,
            TaskListPage::SLUG,
            array( $list_page, 'render' )
        );

        $create_hook = add_submenu_page(
            TaskListPage::SLUG,
            __( 'Add New Task', 'smart-task-manager' ),
            __( 'Add New Task', 'smart-task-manager' ),
            CreateTaskPage::CAPABILITY,
            CreateTaskPage::SLUG,
            array( $create_page, 'render' )
        );

        self::$hooks = array(
            'list'   => $list_hook,
            'create' => $create_hook,
        );

        add_action( "load-{$create_hook}", array( $create_page, 'maybe_handle_submission' ) );
    }
}
