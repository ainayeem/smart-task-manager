# Smart Task Manager — Project Plan

A lightweight WordPress admin plugin that manages tasks on a **Kanban board**
(Pending / Completed) with drag-and-drop, priority reordering, inline
create / edit / delete, light–dark theming, and Sonner-style toasts.

Version: **1.11.0** · Requires: WordPress 5.8+, PHP 7.4+

---

## 1. Goals

| # | Goal | Status |
|---|------|--------|
| 1 | Two screens: a create-task page and a task-list page | ✅ |
| 2 | Task list rendered as a Kanban board (column per status) | ✅ |
| 3 | Drag tasks **between** columns to change status (persisted) | ✅ |
| 4 | Drag tasks **within** a column to set priority order (persisted) | ✅ |
| 5 | shadcn/ui-flavored UI, Teal theme, fully responsive | ✅ |
| 6 | Light / dark toggle (persisted, no flash) | ✅ |
| 7 | Success/error feedback as toasts | ✅ |
| 8 | Per-card **delete** (AJAX) | ✅ |
| 9 | Task **description** (textarea → shown on card) | ✅ |
| 10 | **New Task** opens a modal on the board (AJAX create) | ✅ |
| 11 | Per-card **edit** via the same modal (AJAX update) | ✅ |

---

## 2. Architecture at a glance

```
Browser (admin page)
   │  drag / click / submit
   ▼
assets/js  ──fetch(admin-ajax.php)──►  Ajax\*AjaxHandler
   ▲                                        │
   │ localized STM_Data (nonce, actions)    ▼
Templates (PHP views)                 Repositories\TaskRepository
   ▲                                        │
   │ render()                               ▼
Admin\*Page                            wp_posts + post_meta  (CPT: stm_task)
```

- **Bootstrap → Container → ServiceProviders.** Each feature registers its own
  WordPress hooks in a `register()` method; nothing is wired globally.
- **One class per responsibility**, role-based suffixes (`*Page`,
  `*AjaxHandler`, `*Repository`, `*ServiceProvider`).
- **Templates only escape and loop** — no business logic.
- **All DB access lives in `TaskRepository`** — the only place that touches
  `wp_insert_post` / `WP_Query` / `post_meta`.

---

## 3. Data model

- **Custom post type `stm_task`** — private, no public UI (`public=false`,
  `show_ui=false`). Storage only, backs the custom admin screens.
- **Title** → `post_title`.
- **Description** → `post_content`.
- **Status** → post meta `_stm_status` (`pending` | `completed`).
- **Priority / order** → native `menu_order` (0 = top). Board query sorts
  `menu_order ASC, date DESC`, so never-reordered tasks stay newest-first.
- `Models\Task` is a plain value object (id, title, status, description) — no
  query logic. `Utils\TaskStatus` is the single source of truth for the
  allowed status values + labels.

---

## 4. Folder structure

```
smart-task-manager/
├── smart-task-manager.php     # Header + constants + bootstrap only
├── composer.json              # PSR-4: SmartTaskManager\ → includes/
├── uninstall.php              # Deletes all stm_task posts on uninstall
├── plan.md                    # This document
├── README.md
├── assets/
│   ├── css/stm-admin.css      # Whole UI (tokens + board + modal + toasts + dark)
│   └── js/
│       ├── stm-kanban.js      # Board: drag, reorder, modal CRUD, toasts
│       └── stm-theme.js       # Light/dark toggle + persistence (head, no flash)
├── templates/partials/        # Plain PHP views (escaping + loops only)
│   ├── task-list-page.php     # Board wrapper (header + board + modal)
│   ├── kanban-board.php       # Columns + cards
│   ├── task-modal.php         # New/Edit task modal
│   ├── create-task-page.php   # Standalone "Add New Task" screen wrapper
│   ├── task-form.php          # Create form fields (standalone page)
│   └── theme-toggle.php       # Light/dark icon button
└── includes/                  # PSR-4 autoloaded classes
    ├── Plugin.php             # Registers every ServiceProvider
    ├── Activation.php         # Registers CPT + flush rewrite on activate
    ├── Deactivation.php
    ├── Illuminate/            # Tiny container
    │   ├── Container.php
    │   └── ServiceProvider.php (abstract base)
    ├── Cpt/
    │   └── TaskPostTypeServiceProvider.php
    ├── Admin/
    │   ├── AdminMenuServiceProvider.php   # Menu + sub-pages, stores page hooks
    │   ├── AdminAssetsServiceProvider.php # Enqueues CSS/JS + localizes STM_Data
    │   ├── TaskListPage.php               # Kanban board screen
    │   └── CreateTaskPage.php             # Standalone create screen
    ├── Ajax/
    │   ├── AjaxServiceProvider.php        # Wires all wp_ajax_ hooks
    │   ├── TaskCreateAjaxHandler.php      # stm_create_task
    │   ├── TaskUpdateAjaxHandler.php      # stm_update_task
    │   ├── TaskStatusAjaxHandler.php      # stm_reorder_tasks (move + reorder)
    │   └── TaskDeleteAjaxHandler.php      # stm_delete_task
    ├── Repositories/
    │   └── TaskRepository.php             # All DB access for stm_task
    ├── Models/
    │   └── Task.php                       # Value object
    └── Utils/
        └── TaskStatus.php                 # Status constants + labels
```

---

## 5. Request flows

### Boot
`plugins_loaded` → `stm_boot()` → `Plugin::boot()` → `Container::register()`
for each provider (CPT, AdminMenu, AdminAssets, Ajax). Composer autoloads all
classes; the main file `require`s `vendor/autoload.php`.

### Create a task (board modal)
1. Click **New Task** → `stm-kanban.js` opens the modal in create mode.
2. Submit → `fetch` POST `stm_create_task` (nonce + fields).
3. `TaskCreateAjaxHandler` verifies nonce + capability, sanitizes, calls
   `TaskRepository::create()`, returns the new task as JSON.
4. JS builds the card, inserts it at the top of its status column, toasts.

### Edit a task
Pencil button → modal prefilled (edit mode) → submit `stm_update_task` →
`TaskUpdateAjaxHandler` → `TaskRepository::update()` → JS patches the card in
place and moves it to another column if the status changed.

### Drag: move + reorder
On drop, JS computes the slot from the pointer position, reorders the DOM, and
POSTs the target column's **full ordered id list** + status to
`stm_reorder_tasks`. `TaskRepository::update_order()` writes each task a
sequential `menu_order` and stamps the status. Failure reverts the DOM + toasts.

### Delete
Trash button → confirm → `stm_delete_task` → `TaskRepository::delete()`
(`wp_delete_post`) → card removed, counts refreshed, toast.

---

## 6. Frontend / UI

- **Design system**: shadcn/ui-flavored, defined as CSS custom properties on
  `.stm-wrap` (neutral zinc base + **Teal** accent). One token set powers the
  board, modal, forms, and toasts.
- **Dark mode**: `stm-theme.js` stamps `data-stm-theme` on `<html>` (from the
  head, before paint → no flash); CSS overrides the tokens under
  `html[data-stm-theme="dark"]` and darkens the surrounding wp-admin canvas.
  The script only loads on this plugin's pages, so other admin screens are
  never affected.
- **Toasts**: Sonner-style, mounted on `<body>`, auto-dismiss, click-to-close.
- **Responsive**: board is 70% wide and centered on desktop; columns stack to
  full width at ≤782px; modal and forms adapt at ≤600px.
- **A11y / motion**: focus-visible rings, `aria-label`s, `role="dialog"`,
  `prefers-reduced-motion` disables animations.

---

## 7. Conventions (enforced like a linter)

- **Prefix `stm_` / `stm-` / `STM_`** on everything non-namespaced: functions
  (`stm_boot`), constants (`STM_VERSION`), meta (`_stm_status`), nonces
  (`stm_kanban_nonce`, `stm_task_nonce`), CSS classes (`.stm-card`,
  `.stm-column__title`), ids (`#stm-board-root`), and the JS global `STM_Data`.
- **PSR-4 namespacing**: `SmartTaskManager\` → `includes/`; sub-namespaces
  mirror folders exactly; one class per file; classes loaded only via Composer.
- **Asset scoping**: prefixed file names + enqueue handles; assets load only on
  the plugin's own screens; **no inline `<style>` / `<script>`**.
- **Security**: every AJAX handler runs `check_ajax_referer` + `current_user_can`
  and sanitizes all input; every template escapes on output.

---


