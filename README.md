# CEMS: Campus Event Management System

A web system for creating, browsing and registering for university events, built in procedural PHP with MySQL/MariaDB.

This repository is the **maintenance and evolution workspace** for the KK45103 Software Evolution Management group project (UMS, Semester I 2026/2027). Tag `v1.0` is the inherited legacy baseline. Tag `v2.0` is the evolved system after the approved Change Requests (CRs).

---

## 1. Features (v1.0 baseline)

| Module | Folder | What it does |
|---|---|---|
| Authentication | `auth/` | Register, login, logout, sessions, notification inbox, (placeholder) forgot password |
| Events (user side) | `events/` | Create / edit / delete own events, register and unregister, give feedback, view participants, CSV export, broadcast messages |
| Admin panel | `admin/` | Dashboard, statistics, manage all events, participants and feedback |
| Shared includes | `include/` | Top navigation, footer, `sendNotification()` (database notification + email) |
| Database | `cems.sql` | 7 tables: `users`, `events`, `event_category`, `event_registrations`, `event_feedback`, `notifications`, `user_event_recommend` |

## 2. Environment requirements

| Component | Version used by the baseline |
|---|---|
| XAMPP | 8.2.x (Apache + MariaDB + PHP) |
| PHP | 8.2 (8.0+ should work), `mysqli` extension enabled |
| MariaDB / MySQL | MariaDB 10.4 (MySQL 8 compatible) |
| Browser | Any modern browser |

No build step or package manager is used in v1.0. The application runs directly from source.

## 3. Build and run (local)

> **Important (v1.0 limitation):** `config.php` hard-codes the project path as `/cems/Individual`, so the code **must** live in `htdocs/cems/Individual`. This is tracked as a refactoring CR.

1. Install XAMPP and start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Clone the repository into the expected folder:
   ```bash
   git clone https://github.com/<your-username>/<repo-name>.git C:/xampp/htdocs/cems/Individual
   ```
3. Open <http://localhost/phpmyadmin>, create a database named **`cems`** (collation `utf8mb4_general_ci`), then **Import** `cems.sql`.
4. Import `migrations/002_attendance.sql` into the same database (v2.0 only). If your database settings are different, copy `config.example.php` to `config.local.php` and edit it.
5. Open <http://localhost/cems/Individual/>.

Optional connectivity check: `php scripts/test_db_connection.php` (run from the project folder).

### Demo accounts (seed data)

All seed data is **sanitized**: names, emails and phone numbers are fictional. Every demo account uses the password **`Demo@1234`**.

| Role | Email |
|---|---|
| Admin | `admin@example.com` |
| Staff (user) | `staff@example.com` |
| Student (user) | `student.a@example.com`, `student.b@example.com`, `student.c@example.com` |

## 4. Known issues in the v1.0 baseline

These were found during program comprehension and reverse engineering. They are the input to the Change Requests.

- `require_admin()` exists in `auth/session.php` but is never called, so admin pages are reachable by normal users (and some by visitors who aren't logged in).
- `admin/events/delete.php` doesn't load the session at all, so events can be deleted without logging in.
- `admin/events/create_action.php` accepts uploads of any file type.
- `events/create_action.php` trusts a `created_by` value posted by the client.
- User-side role checks compare against `'admin'`, but the database stores `'Admin'`, so admins are not recognised there.
- `auth/forgot_password_action.php` doesn't update the database and reflects the email address back unescaped (XSS).
- `DEBUG_MODE` is on, so PHP errors are shown to visitors.
- The environment is hard-coded: project path, `DOCUMENT_ROOT`-based includes and database credentials.
- There is duplicated logic between `events/` and `admin/events/`. There is schema drift: an unused `user_event_recommend` table, a `notifications.email` column referenced in `events/register.php` but missing from the schema, and missing foreign keys on `event_registrations` and `event_feedback`.

## 5. Configuration management conventions

### Branches

| Branch | Purpose |
|---|---|
| `main` | Released, tagged baselines only (`v1.0`, `v2.0`). Protected: changes arrive only through reviewed PRs. |
| `develop` | Integration branch. All CR branches merge here first. |
| `bugfix/CR-xxx-*` | Defect fixes approved by the CCB |
| `refactor/CR-xxx-*` | Structural or environment improvements with no new behaviour |
| `feature/CR-xxx-*` | New capabilities |

### Commit messages ([Conventional Commits](https://www.conventionalcommits.org/))

```
<type>(<scope>): <summary> [CR-xxx]

Refs #<issue-number>
```
Types: `feat`, `fix`, `refactor`, `docs`, `chore`, `test`, `build`. Every commit that changes code must reference an **approved CR ID**.

### Workflow

1. A CR is raised as a GitHub Issue (template: *Change Request*).
2. The CCB (all three members) evaluates it and labels it `ccb-approved` or `ccb-rejected`.
3. The implementer branches from `develop` (`git switch -c bugfix/CR-002-... develop`).
4. A Pull Request into `develop` needs **at least one approving review from another member**.
5. After regression checks pass on `develop`, a release PR merges `develop` → `main` and the release is tagged.

## 6. Releases

| Tag | Meaning |
|---|---|
| `v1.0` | Initial legacy baseline (sanitized import of the original system) |
| `v2.0` | Evolved system baseline after the approved CRs |

See [`CHANGELOG.md`](CHANGELOG.md) for details.

## 7. Team

| Role | Member |
|---|---|
| Member 1: Codebase Custodian & Evolution Governance Architect (original author) | Mohamad Akmal Rizal bin Zafer |
| Member 2: Lead Comprehension & Reverse Engineering Analyst | Duncan Bradford S. John |
| Member 3: Lead SCM | Muhammad Zulaidil Aiqal Bin Ramlee |
