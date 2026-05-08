# BEL Kotdwar Examination Portal — PRD

## Original Problem Statement
Improve this application UI / colour tone / animation, etc., to be more
professional like a Government official portal.  Make the app structure more
professional and well-structured (CSS / backend file separated for easy bug-fix
in each tab and future updates, etc.).  Test and debug the complete application
and prepare three updated, detailed PDF guides:
1. Student guide
2. Admin guide
3. Developer / Technical guide

Source repository: https://github.com/amit-kumar84/bel_exam_portal-2.0.git

## Stack
- **Server**: PHP 8.2 (built-in dev server on ports 3000 + 8001 via supervisor)
- **Database**: MariaDB 10.11
- **Frontend**: Bootstrap 5.3.2 + FontAwesome 6.5.1 (offline) + Vanilla JS
- **Docs**: ReportLab + python-pptx (for PDF generation)

## User Personas
- **Candidate / Student** – takes assigned exams in a lockdown environment.
- **Admin** – manages students, exams, questions, monitoring, results.
- **Super Admin** – full access, audit log, admin governance, trash.
- **Developer / DevOps** – maintains, debugs, deploys.

## Core Requirements (static)
1. Government-of-India / Defence-PSU formal styling (navy + saffron + green,
   restrained, no rainbow gradients or shimmer).
2. Modular CSS architecture — each visual concern lives in its own file under
   `assets/css/modules/` so each tab can be tweaked without side-effects.
3. Three PDF guides regenerated from refreshed screenshots.
4. End-to-end smoke test of admin and student auth + key APIs.

## What Has Been Implemented (this session — May 2026)
- **CSS restructured** into 14 modules under `/app/assets/css/modules/`:
  01-base · 02-layout · 03-buttons · 04-forms · 05-cards · 06-tables ·
  07-modals · 08-admin · 09-student · 10-exam · 11-dashboard · 12-login ·
  13-notifications · 14-utils.  `app.css` is now a thin barrel of `@import`s.
- **Visual redesign** to government-official tone:
  - Solid navy hero/login panels with saffron accent (no rainbow shimmer)
  - Restrained stat-card colours (cyan / saffron / green / navy)
  - Calmed-down animations (no pulsing buttons, no shine sweeps)
  - Cleaner sidebar with saffron active-indicator stripe
  - Plain status pills, professional alert palette
- **Inline `<style>` removed** from `includes/footer.php` (~7 KB) — confirm
  modal styles consolidated into `07-modals.css`.
- **PDFs regenerated** at `/app/docs/`:
  - `Guide_1_Student.pdf`
  - `Guide_2_Admin.pdf`
  - `Guide_3_Developer_Technical.pdf`
  Old guides (`Guide_1_Super_Admin.pdf`, etc.) replaced with the user's
  preferred set.
- **Documentation builder rewritten** (`docs/build_docs.py`) — refreshed
  screenshots, new audience targeting, new dev guide section listing the
  modular CSS map and per-tab debugging cheat sheet.
- **Environment provisioned**:
  - Installed PHP 8.2 + MariaDB; supervisor configured to launch
    `php -S 0.0.0.0:3000` (frontend route) and `php -S 0.0.0.0:8001` (`/api/*`)
    plus `mariadbd`.
  - Database `bel_exam_portal` initialised from `schema.sql` +
    `sample_data.sql`; `belapp` MySQL user created (replaces `root`).
  - `includes/config.php` updated with the new DB credentials.
- **Smoke tests** (curl + Playwright):
  - Public landing, admin login, admin dashboard, students/exams/questions/
    live-monitor/results pages render correctly.
  - Student login → dashboard renders the available examinations cards.
  - Admin auth + `/api/dashboard-data.php` returns JSON with totals, active
    exam windows, currently-writing list.
  - All API endpoints reject unauthenticated requests with `{ok:false,
    error:"unauthorized"}`.

## Known Limitations
- Forgot-password is intentionally disabled by design (admin-issued credentials).
- SMTP is disabled by default — banner shows in admin/students.php until
  configured in `includes/config.php`.
- The legacy monolithic stylesheet is kept as `assets/css/app.legacy.css.bak`
  for reference / quick rollback.

## Backlog (P0 / P1 / P2)
- **P1** – Wire automated PHPUnit / Pest tests for auth + API.
- **P1** – Add a CI pipeline that re-builds the PDFs whenever screenshots or
  build_docs.py change.
- **P2** – Add per-exam analytics charts (avg, median, pass rate) to
  `admin/results.php`.
- **P2** – Replace browser-print PDFs with server-side TCPDF for crisper
  hall-tickets and per-attempt sheets.
- **P2** – Add Two-Factor login for Super Admin.

## Next Tasks
1. Roll out to staging (XAMPP / LAMP) and verify offline-asset bundling.
2. Have the BEL Kotdwar Controller review the three PDF guides.
3. Decide whether the legacy stylesheet backup file can be deleted.
