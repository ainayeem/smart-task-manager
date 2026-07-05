# Smart Task Manager

A lightweight WordPress admin plugin that manages tasks on a **Kanban board**
(Pending / Completed). Drag tasks between columns to change status, reorder them
within a column to set priority, and create / edit / delete tasks inline — all
without a page reload. Ships with a shadcn/ui-flavored Teal theme, a light/dark
toggle, and Sonner-style toasts.

- **Version:** 1.0.0
- **Requires:** WordPress 5.8+, PHP 7.4+
- **Author:** Ashikul Islam Nayeem

For the full architecture and design decisions, see [`plan.md`](plan.md).

---

## Screenshots

**Kanban board** — columns per status, drag to move/reorder, task cards with title + description:

![Task Manager board](assets/screenshots/board.png)

**New Task modal** — create a task without leaving the board:

![Add New Task modal](assets/screenshots/new-task-modal.png)

---

## Features

- Kanban board with a column per status (Pending / Completed)
- Drag-and-drop to **move** a task between columns (status change)
- Drag-and-drop to **reorder** tasks within a column (priority)
- Create a task from a **modal** on the board (no reload)
- **Edit** any task in the same modal; **delete** with confirmation
- Task **title + description**, shown on each card
- Light / dark theme toggle (remembered per browser)
- Responsive layout + accessible, animated UI

---

## Installation

### Option A — install the folder directly

1. Copy the `smart-task-manager` folder into your site's
   `wp-content/plugins/` directory.
2. From the plugin folder, install the autoloader:
   ```bash
   composer install --no-dev
   # or, if dependencies are already vendored:
   composer dump-autoload
   ```
   > The plugin loads its classes through `vendor/autoload.php`. If the
   > `vendor/` folder is missing, run one of the commands above.
3. In **wp-admin → Plugins**, activate **Smart Task Manager**.
4. Open **Task Manager** in the admin sidebar.

### Option B — install from a ZIP

1. Zip the `smart-task-manager` folder (make sure `vendor/` is included).
2. In **wp-admin → Plugins → Add New → Upload Plugin**, choose the ZIP and
   click **Install Now**, then **Activate**.

### Using it

- **Task Manager** (top-level menu) → the Kanban **board**.
- Click **New Task** → fill the modal → the card appears on the board.
- **Drag** a card to another column to change its status, or up/down inside a
  column to reprioritize.
- Hover a card for the **edit** (pencil) and **delete** (trash) buttons.
- Toggle light/dark with the icon at the top-right of the board.

### Uninstalling

Deleting the plugin from **wp-admin → Plugins** runs `uninstall.php`, which
permanently removes every task and its metadata.

---

## How tasks are stored

Tasks are **not** kept in a custom database table — they use WordPress's own
posts system via a private custom post type, so they inherit WordPress
capabilities, sanitization, and cleanup for free.

| Task field | Where it lives |
|---|---|
| Post type | `stm_task` (private: `public=false`, `show_ui=false`) |
| Title | `wp_posts.post_title` |
| Description | `wp_posts.post_content` |
| Status | post meta `_stm_status` → `pending` or `completed` |
| Priority / order | native `wp_posts.menu_order` (`0` = top of its column) |

Details:

- The board query sorts by `menu_order ASC, date DESC`, so reordered tasks keep
  their explicit order while never-reordered tasks stay newest-first.
- **All** database access is funnelled through a single class,
  `Repositories\TaskRepository` (create / read / update / update order /
  delete) — no other class touches `wp_insert_post`, `WP_Query`, or post meta.
- Every write goes through an AJAX endpoint that verifies a nonce
  (`stm_kanban_nonce`), checks the `edit_posts` capability, and sanitizes input.

---

## Tech notes

- **PSR-4 autoloading** (`SmartTaskManager\` → `includes/`) via Composer; a tiny
  service container boots one `ServiceProvider` per feature.
- **Vanilla JavaScript** (no framework) for drag-and-drop, the modal, and
  toasts; **plain CSS** design tokens for theming.
- Follows strict prefixing (`stm_` / `stm-` / `STM_`) to avoid collisions, and
  keeps templates limited to escaping + loops.

---

## Credits

- **Built with the help of [Claude Code](https://claude.com/claude-code)**
  (Anthropic's agentic CLI, powered by Claude Opus) — used for scaffolding the
  architecture, writing the PHP/JS/CSS, and iterating on the UI.
- **UX / board design references:**
  - [Nifty](https://niftypm.com/) — task-card layout and Kanban interactions.
  - [Jira](https://www.atlassian.com/software/jira) — board columns, drag-to-move
    status workflow, and prioritization.
- **UI styling** inspired by [shadcn/ui](https://ui.shadcn.com/) and the
  [Sonner](https://sonner.emilkowal.ski/) toast component.

---

## License

GPL-2.0-or-later.
