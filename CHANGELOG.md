# Changelog

All notable changes to CEMS are documented here.
Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Versions follow the release tags.

## [Unreleased]
_Changes merged into `develop` but not yet released go here, grouped as Added / Changed / Fixed / Removed, each with its CR ID._

### Added
- Organizers and admins can mark participants as Attended or Absent, and the CSV export includes it. (CR-001, #1)
- Database migration `migrations/002_attendance.sql`. (CR-001, #1)

### Changed
- Settings can be overridden in `config.local.php`, and `composer.json` was added. (CR-003, #3)

### Fixed
- Admin pages now require the Admin role, and events can't be deleted without logging in. (CR-002, #2)
- Posters must be image files, and the event creator comes from the login session. (CR-002, #2)
- Fixed admin role checks, an XSS problem in forgot password, and visible PHP errors. (CR-002, #2)

## [1.0] - Initial legacy baseline
### Added
- Imported the original CEMS source code as the maintenance baseline.
- Sanitized seed data (`cems.sql`): personal names, emails, phone numbers and password hashes replaced with demo values. One poster's contact numbers were blurred, and one unused image containing personal contact details was removed.
- README with environment requirements and build/run instructions.
- `.gitignore`, `.gitattributes`, Pull Request template and Change Request issue template.
