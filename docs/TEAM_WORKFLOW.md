# Team Workflow & Engineering Standards (`Devaura-LMS`)

Aligned with the **Nov 18, 2026 Architecture & Security Review** and our **Lucidchart Diagrams** (Proposed Process Flowchart, Use Case Diagram, DFD, ERD).

---

## 1. Division of Responsibilities
| Member | Role | Primary Folders / Deliverables |
| :--- | :--- | :--- |
| **Anthony** | Backend Developer | `app/`, `routes/`, `tests/`, Spatie RBAC, Auth/OTP, QR Service, Bulk Import, Postman & PHPUnit |
| **Shaina** | Frontend Developer | `resources/views/`, `public/vendor/`, Bootstrap 5 (offline), mobile-responsive UI & `@can` buttons |
| **Kyle** | Document Analyst / Database Developer | Normalized MySQL (`devaura_lms`) schema, ERD/DFD/Flowchart/Use Case documentation, migrations |
| **Kristine** | Project Manager / QA | Notion sprint tracking, QA checklist (RBAC, CSRF, XSS, SQLi, Postman, mobile responsiveness) |

> **AI Tool Rule (Antigravity / Codex / Claude):** Read [AGENTS.md](../AGENTS.md) and [Sprint Status](SPRINT_STATUS.md) before working. Follow the [UI rules](UI_RULES.md) or [backend rules](BACKEND_RULES.md) for the assigned task.

---

## 2. Sprint & Notion Workflow
1. **Notion Board Statuses:** `Not Started` → `In Progress` → `Postponed` / `Done`.
2. **Branch per Task:** Start from the branch containing the required sprint work. Verify the base branch before opening a pull request.
3. **Pull Request & QA Gate:** Never merge directly to `main` until:
   - `php artisan test` passes (100% green).
   - **Postman or Apidog Verification** passes (`GET`, `POST`, `PUT/PATCH`, `DELETE`, CSRF token handling, expected `200`/`201`/`403`/`422` codes).
   - **Security Checks** pass (3/min login rate limit, `PreventBackHistory`, active check, no raw SQL, Blade escaping).
   - **Responsiveness Check** passes (Chrome DevTools / mobile screen viewer for grids, cards, and inputs).
4. **Sprint closeout** follows the [sprint handoff rule](../AGENTS.md#sprint-handoff-rule). Record historical QA in the [sprint archive](archive/README.md).

---

## 3. Localhost (Dec 1 Defense) vs. Hostinger (Next Phase)
- **Localhost Prototype (Laragon, `http://localhost:8000`):**
  - Uses local MySQL (`devaura_lms`), offline assets in `public/vendor/`, and `MAIL_MAILER=log` (or Gmail SMTP if Wi-Fi is available during defense).
  - Run `php artisan test` against the dedicated MySQL database `devaura_lms_test`.
- **Cloud Deployment (Hostinger — Next Phase):**
  - Restrict admin/staff routes to the school network while allowing external student/faculty portal access.
