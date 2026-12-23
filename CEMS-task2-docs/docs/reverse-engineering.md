# CEMS reverse engineering (Task 2)

## Task 2: Reverse engineering

The `v1.0` baseline of CEMS is analysed with Understand to recover its architecture, dependencies and functions.

### Execution steps

1. Clone the public repository `GoldProxima/cems-evolution` and check out the `v1.0` tag (`git checkout v1.0`).

   ![Git remote and checkout of the v1.0 tag in PowerShell](images/01-git-checkout.png)
2. Create a new Understand project on the folder, with PHP as the language.

   ![Understand project configuration with the Web language selected](images/02-project-setup.png)

   The **Web** language option is the one that parses PHP.
3. Run the analysis and wait for it to finish.

   ![Understand analysis of CEMS: project browser and overview](images/03-analysis.png)

   Understand (build 1271) reported 100% parse accuracy over 52 files, 6,884 lines and 6 functions.
4. Generate the dependency graph from the directory structure.
5. Open Project → Dependency Matrix on the directory structure.
6. Inspect `require_admin` in `auth/session.php` to see its callers.

   ![Understand Information Browser for require_admin showing only its definition](images/04-require-admin.png)

   The only reference is the definition at `session.php` line 21, so nothing calls `require_admin`.

### Deliverable (a): Architecture dependency graph

![Understand internal dependency graph of CEMS](images/05-dependency-graph.png)

The graph shows three layers: `events/`, `admin/` and the root pages use `auth/` and `include/`, and these rest on `config.php`. Arrow labels match the counts in the Dependency Matrix. `css/` and `assets/` have no code dependencies here.

CEMS has no class layers, so its components are folders: `auth/`, `events/`, `admin/`, `include/`, plus `config.php` and the root pages.

### Deliverable (b): Dependency Structure Matrix and data flow

![Understand Dependency Matrix of CEMS top-level folders and files](images/06-dsm.png)

Read down a column to see what that component depends on; the numbers count the references.

- **`config.php` is the most used component.** `events/` (60) and `admin/` (30) rely on it most, and it depends on nothing.
- **`auth/` is the second shared layer,** used by `events/` (16), `admin/` (7) and `dashboard.php` (1).
- **No cycles appear at this level.** All dependencies sit below the diagonal.
- **`events/` and `admin/` do not depend on each other,** although they repeat similar participant logic. The matrix does not show duplication.
- **Some includes are missing.** `dashboard.php` includes `include/topNav.php` (line 237), but the matrix shows no such dependency. Includes built with `__DIR__` appear not to be resolved, so coupling to `include/` is understated.

The source code shows these dependencies, which should be compared with the matrix:

| Component | Includes |
| --- | --- |
| `auth/session.php` | `config.php` |
| `events/*` | `config.php`, `auth/session.php`, some use `include/` |
| `admin/*` | `config.php`, `auth/session.php`, `admin/include/`; some use `include/functions.php` |
| Root pages | `config.php`, `auth/session.php`, `include/` |

The main data flow is: browser form → `*_action.php` script → MariaDB through the global `$conn` → redirect or HTML page. Every module depends on `config.php`, so a change there can affect the whole system.

## Deliverable (c): Recovered functional specification

CEMS lets users create university events, register for them and give feedback, while admins oversee events and statistics. Data is stored in MariaDB (`cems`) and accessed with `mysqli`; login state is kept in PHP sessions. The findings below come from reading the `v1.0` source and were not run-tested.

### Features

| Feature | Main files | Tables | User interaction |
| --- | --- | --- | --- |
| Register and log in | `auth/register_action.php`, `auth/login_action.php` | `users`, `notifications` | Forms; welcome notification |
| Browse events | `index.php`, `events/event_details.php` | `events`, `event_category` | Filter by category, open details |
| Manage own events | `events/create_action.php`, `edit_action.php`, `delete.php` | `events` | Forms and poster upload |
| Join or leave an event | `events/register_action.php`, `unregister.php` | `event_registrations` | Buttons and pop-up messages |
| Participants and CSV export | `events/participants.php`, `participant_action.php` | `event_registrations`, `users` | Table, export link |
| Broadcast message | `events/broadcast_action.php` | `notifications` | Organiser sends to approved participants |
| Feedback | `events/feedback_action.php` | `event_feedback` | Rating and comments, once per user per event |
| Admin panel | `admin/index.php`, `statistic.php`, `events/*` | All main tables | Dashboard, statistics, event management |

### Authentication

Passwords are verified against a hash, and the user’s ID and role are stored in the session (`auth/login_action.php`).

```php
if (!password_verify($password, $u['password'])) {
    die('Invalid credentials.');
}
...
$_SESSION['role'] = $u['role'];
```

### Event registration

A logged-in user is checked against the participant limit and existing registrations, then saved as `Approved` with no manual approval step (`events/register_action.php`).

```php
if (!empty($event['participant_limit']) && $event['current_count'] >= $event['participant_limit']) {
    echo "<script>alert('Sorry, this event is full.'); window.history.back();</script>";
    exit;
}
...
$ins_sql = "INSERT INTO event_registrations (event_id, user_id, name, email, phone, status) VALUES (?, ?, ?, ?, ?, 'Approved')";
```

### Notifications

One shared function saves an in-app notification and then tries to send an email (`include/functions.php`).

```php
function sendNotification($conn, $user_id, $message, $email, $name) {
```

### Access control

An admin check exists in `auth/session.php` but is never called. Admin pages rely on login only, and some have no check at all.

```php
function require_admin() {
    if (!is_logged_in() || !is_admin()) {
        header('HTTP/1.1 403 Forbidden');
        echo "Access denied.";
        exit;
    }
}
```

### Defects recovered for maintenance

| Finding | Location | Effect |
| --- | --- | --- |
| `require_admin` never called | `auth/session.php` | Normal users can open admin pages |
| No session or login check | `admin/events/delete.php`, `admin/events/participant_action.php` | Visitors can delete events or export participant data |
| Arguments passed in the wrong order to `sendNotification` | `admin/events/participant_action.php`, `admin/events/edit_action.php` | The email address is saved as the message |
| Insert uses a missing `notifications.email` column | `events/participant_action.php`, `events/register.php` | The notification insert fails |
| Role compared with lowercase `admin` | `events/participant_action.php`, `events/edit.php` | Admins are not recognised there |
| Participant logic duplicated | `events/` and `admin/events/` | Each change must be made twice |
