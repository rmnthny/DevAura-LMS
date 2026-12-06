# Team Workflow & Engineering Standards (`Devaura-LMS`)

Aligned with the **Nov 18, 2026 Architecture & Security Review** and our **Lucidchart Diagrams** (Proposed Process Flowchart, Use Case Diagram, DFD, ERD).

---

## 1. Division of Responsibilities
| Member | Role | Primary Folders / Deliverables |
| :--- | :--- | :--- |
| **Ramon Anthony V. Dela Fuente** | Sole backend editor | Laravel application logic, routes, server configuration, migrations, seeders, backend tests, and API responses |
| **Shaina Cuevas** | Sole frontend editor | Blade templates, HTML, CSS, JavaScript, images, presentation pages, and offline browser assets |
| **Kyle E. Mata** | Document Analyst / Database Developer | Normalized MySQL (`devaura_lms`) schema design, ERD/DFD/Flowchart/Use Case documentation, and schema change review |
| **Kristine** | Project Manager / QA | Notion sprint tracking, QA checklist (RBAC, CSRF, XSS, SQLi, Postman, mobile responsiveness) |

Start in the VS Code integrated terminal for the open project. Check the repository root, branch, and working tree before editing or pulling. Start localhost from that same checkout.

Assign backend changes to Ramon Anthony and frontend changes to Shaina. QA may review both layers and report defects. For a fix that needs both layers, identify each part in the handoff and have its owner implement it. For example, Ramon Anthony enforces the copy limit on the server and Shaina applies the corresponding input behavior and renders validation messages.

AI assistants follow the same ownership boundary and edit only the layer whose owner directs the work. Read [AGENTS.md](../AGENTS.md), [Sprint Status](SPRINT_STATUS.md), and the applicable [backend](BACKEND_RULES.md) or [frontend rules](UI_RULES.md).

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
