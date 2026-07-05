# Smart Task Manager

A lightweight WordPress plugin that adds a **Task Manager** admin page where
users can create simple tasks (Title + Status) and see them listed in a
table. Built to match WordPress.org Plugin Directory standards.

Prefix used throughout the codebase: **`stm_`** / **`STM_`** (functions,
options, hooks, nonces, DB meta keys) and **`SmartTaskManager\`** (PHP
namespace root).

---

## Part 1 — Plan

### What the plugin does and how it works

- Adds a top-level admin menu item called **"Task Manager"**.
- On that page, an admin/editor can:
  - Fill in a form with **Task Title** (text) and **Task Status**
    (`Pending` or `Completed`) and submit it.
  - See a table below the form listing **every task** with its title and
    current status.
- Submitting the form does a standard WordPress admin POST flow:
  `nonce check → capability check → sanitize input → validate → save →
  redirect (POST/Redirect/GET) → show a success/error admin notice`.
- Internally, each task is stored as a Custom Post Type post
  (`stm_task`). The status is stored as post meta (`_stm_status`). A thin
  `TaskRepository` class is the only place that talks to `wp_insert_post`
  / `WP_Query`, so the rest of the plugin works with a plain `Task` model
  object instead of raw `WP_Post`/arrays.
- A tiny internal service-container (`illuminate/Container.php` +
  `ServiceProvider.php`) wires everything together from `Plugin.php`, so
  every feature (CPT registration, admin menu, admin assets) is a small,
  independent `ServiceProvider` class rather than a pile of loose
  `add_action()` calls in the bootstrap file.

### File and folder structure

```
smart-task-manager/
├── smart-task-manager.php     # Header comment + bootstrap only. No logic.
├── composer.json              # PSR-4 autoload mapping
├── uninstall.php              # Deletes all stm_task posts on uninstall
├── README.md
├── assets/
│   └── css/
│       └── stm-admin.css      # Status badge + table styling
├── templates/
│   └── partials/
│       ├── task-page.php      # Wrapper: notices + includes form/table
│       ├── task-form.php      # Create-task form (view only)
│       └── task-table.php     # Task list table (view only)
└── includes/                  # PSR-4 autoloaded, SmartTaskManager\ root
    ├── Plugin.php                          # Bootstraps + registers providers
    ├── Activation.php                      # register_activation_hook target
    ├── Deactivation.php                    # register_deactivation_hook target
    ├── Illuminate/
    │   ├── Container.php                   # Minimal service container
    │   └── ServiceProvider.php             # Base class, abstract register()
    ├── Cpt/
    │   └── TaskPostTypeServiceProvider.php  # Registers the stm_task CPT
    ├── Admin/
    │   ├── AdminMenuServiceProvider.php     # Adds the "Task Manager" menu
    │   ├── AdminAssetsServiceProvider.php   # Enqueues stm-admin.css
    │   └── TaskManagerPage.php              # Handles form POST + renders page
    ├── Models/
    │   └── Task.php                         # Plain data object: id/title/status
    ├── Repositories/
    │   └── TaskRepository.php               # wp_insert_post / WP_Query access
    └── Utils/
        └── TaskStatus.php                   # Status constants + labels, no WP calls
```

Class-naming follows the required role suffixes: `*ServiceProvider`,
`*Page`, `*Repository`, plain model (`Task`), and a calculation/constants
helper in `Utils/` (`TaskStatus`) with no WordPress calls inside it.

### How tasks are stored: Custom Post Type (not `wp_options`)

**Decision: Custom Post Type (`stm_task`), not a serialized option.**

Reasons:
- Tasks are a *growing list of discrete records*, each with its own
  identity (title, status, created date, author). That is exactly what
  WordPress posts/CPTs are designed for — `wp_options` is designed for a
  small number of **singleton** settings values, not a collection that
  grows without bound.
- Storing a list in one `wp_options` row means loading and rewriting the
  *entire* list (and re-serializing it) on every single create — that
  gets slow and risks data loss on concurrent writes as the list grows.
  A CPT gives each task its own row in `wp_posts`, so creating one task
  is a single cheap insert.
- `WP_Query`, pagination, `get_post_meta`, capability checks
  (`current_user_can`), and future admin list-table features (sorting,
  search, trash/restore) all come for free with a CPT and would have to
  be hand-rolled on top of an options array.
- The CPT is registered with `public => false` and `show_ui => false` —
  it is purely a storage mechanism. There is no front-end archive/single
  view and no duplicate "Tasks" UI competing with our custom admin page.
- The status field (`Pending`/`Completed`) is a small, fixed enum, so it
  is stored as **post meta** (`_stm_status`), not a taxonomy — a taxonomy
  would be overkill for a two-value flag with no hierarchy or need to
  query "all terms".

### Plugin Directory readiness

- **Coding standards**: 4-space indentation, Yoda-free but explicit
  comparisons, short array syntax, one class per file matching the
  class name, PSR-4 autoloading via Composer (no manual
  `require_once` chains for classes).
- **Naming/prefixing**: every non-namespaced identifier uses the `stm_`
  prefix — CPT slug (`stm_task`), meta key (`_stm_status`), nonce action
  (`stm_task_nonce`), form field names (`stm_task_title`,
  `stm_task_status`, `stm_submit`), CSS classes (`.stm-wrap`,
  `.stm-form`, `.stm-table`, `.stm-badge`, `.stm-badge--pending`), and
  the enqueue handle (`stm-admin`).
- **Security practices**:
  - `if (!defined('ABSPATH')) exit;` guard at the top of every plain PHP
    file that isn't autoloaded.
  - `wp_nonce_field()` / `check_admin_referer()` on the create-task form.
  - `current_user_can('edit_posts')` gate on both rendering the admin
    page and processing its POST handler.
  - All input read through `sanitize_text_field( wp_unslash( ... ) )` /
    `sanitize_key()`, and the status value is whitelisted against
    `TaskStatus::all()` before it is ever saved.
  - All output escaped at print time (`esc_html()`, `esc_attr()`,
    `esc_html_e()`) — templates never trust stored data.
  - No hardcoded strings for user-facing text — everything routed
    through `__()` / `esc_html__()` with the `smart-task-manager` text
    domain, matching the `Text Domain` header.
  - `uninstall.php` cleans up all `stm_task` posts (and their meta, via
    `wp_delete_post( $id, true )`) so the plugin leaves nothing behind
    once deleted — no orphaned custom post type data.
  - No direct `$wpdb` queries (avoids raw SQL / injection surface
    entirely) — everything goes through `wp_insert_post`, `WP_Query`,
    and `get_post_meta`, which already handle escaping internally.

---

## Part 2 — Build notes

See `includes/` for the implementation matching the plan above. Install
by running `composer dump-autoload` (already run — `vendor/autoload.php`
is generated at build time) and activating the plugin from **Plugins →
Installed Plugins** in wp-admin. The **Task Manager** menu then appears
in the left-hand admin sidebar.
