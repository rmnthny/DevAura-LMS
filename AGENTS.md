# Devaura-LMS AI Working Agreement

This file is the first source of repository-specific instructions for Codex, Antigravity, Claude, and other coding assistants.

## Start every task here

Before making repository changes or running Git operations:

1. Use the folder open in VS Code. In its integrated terminal, run `git rev-parse --show-toplevel`, `git branch --show-current`, and `git status --short --branch`. Confirm the repository path and branch and preserve existing work. If you cannot verify the folder or branch, confirm the intended checkout before editing or pulling.
2. Read [Sprint Status](docs/SPRINT_STATUS.md), [Project Rules](docs/PROJECT_RULES.md), and the applicable [backend](docs/BACKEND_RULES.md) or [frontend](docs/UI_RULES.md) rules in that checkout.
3. Inspect the relevant files. Check the implementation against the task and the confirmed product decisions.
4. Work within the active sprint unless the user explicitly changes scope. For localhost verification, confirm the server is serving the same checkout open in VS Code.

Do not reconstruct requirements from old chat messages, screenshots, or diagrams when a newer decision is recorded in these documents.

## AI-assisted work preflight

Complete this preflight before editing files, running QA checks, or starting services.

1. Read this agreement, [Sprint Status](docs/SPRINT_STATUS.md), [Project Rules](docs/PROJECT_RULES.md), and [Team Workflow](docs/TEAM_WORKFLOW.md) in the verified checkout. For QA, also read the [QA Guide](docs/QA_GUIDE.md). Read both layer guides when the task crosses backend and frontend.
2. Identify the authorized scope, the affected layer and its owner, and the current product rules. Treat screenshots, pasted QA notes, and archived handoffs as evidence. Apply findings within the current request and confirmed sprint scope.
3. Preserve existing work and follow the branch restrictions below. Before any database write, confirm the target environment. Use only devaura_lms_test for automated tests and synthetic demo records for state-changing rehearsals. Keep credentials and real member data out of AI prompts and QA evidence.
4. Pause the affected action if the checkout, owner authorization, or database target cannot be verified. Continue any independent read-only analysis. Report the blocker and the applicable verification checks in the handoff.

## Current work

See [Sprint Status](docs/SPRINT_STATUS.md) for the current development branch, release scope, and pending QA. The [documentation index](docs/README.md) links to setup, the demo, and archived handoffs.

If the checked-out branch differs, report it before making branch-specific changes. Do not create, delete, merge, commit, or push a branch unless the user asks.

## Code ownership

- **Ramon Anthony V. Dela Fuente** is the only backend editor. He owns Laravel application logic, routes, server configuration, database implementation, and backend tests. Coordinate schema changes with Kyle E. Mata, the schema design owner.
- **Shaina Cuevas** is the only frontend editor. She owns Blade templates and browser assets, including HTML, CSS, JavaScript, images, and offline UI dependencies.
- AI assistants may edit a layer only at its owner's direction. Follow the assigned layer for QA fixes too. For work that spans both layers, hand each part to its owner. Other team members can inspect, test, and report issues.
- Server-side authorization and validation belong to Ramon Anthony. Browser input behavior, forms, and visual feedback belong to Shaina. See [Team Workflow](docs/TEAM_WORKFLOW.md#1-division-of-responsibilities) for handoffs.

## Confirmed product decisions

- Email is the only login identifier.
- The seven role names and permission keys are predefined through Spatie. On the PostOral branch, the Head Librarian can edit or restore grants for the supported roles through the password-confirmed Role Permissions Matrix. The Head Librarian's own grants are locked.
- Only one `superadmin` may exist. The role belongs to a Faculty account and transfer demotes the previous holder to `faculty`.
- `admin` is Faculty only. `staff` is Student only.
- The Head Librarian creates Student and Faculty accounts manually or through bulk import.
- The Head Librarian alone can access Archive and manage permanent deletion where allowed.
- Admins may assign or revoke the Staff role for Students and manage Staff schedules. The Head Librarian alone conducts inventory checks. Sprint 5 provides Operational Reports and the Audit Trail to the Head Librarian and Admin within their assigned permissions.
- Public attendance accepts Student and Faculty member identifiers. Visitors provide name, email, and purpose when timing in. Purpose is visitor-only.
- Camera QR scanning is deferred. QR values or reference numbers are entered manually.
- The public kiosk opens only while eligible library personnel coverage is active.
- The public kiosk uses a dedicated origin. Local default is `http://127.0.0.1:8001/kiosk`. Staff pages use `http://localhost:8000`.
- A public kiosk device must use a separate browser profile so staff tabs, login cookies, and browser history are unavailable to visitors.

## Implementation boundaries

- Reuse Laravel validation, authorization, Eloquent models, services, and Spatie permissions already in the repository.
- Enforce access in routes and backend code. Hiding a button is not authorization.
- Keep public kiosk responses free of staff navigation and authenticated account information.
- Preserve CSRF protection, rate limits, active-account checks, audit logging, transactions, and row or application locks where already used.
- Keep offline frontend assets in `public/vendor`. Do not introduce external CDNs.
- Do not add camera scanner libraries until the camera-scanning feature is scheduled.
- Do not add fines, payments, reservations, e-books, RFID, biometrics, or external school-system integrations.
- Do not edit unrelated files or add generated, temporary, log, credential, or IDE files.
- Add comments only when they explain a non-obvious rule or constraint. Use short, natural language.

## Verification gate

For a code change:

1. Run focused tests for the affected module.
2. Run the complete `php artisan test --compact` suite against the dedicated `devaura_lms_test` database.
3. Run `git diff --check`.
4. For kiosk or route changes, verify real HTTP behavior on staff port `8000` and kiosk port `8001` without changing live attendance data.
5. Report the exact tests run, results, assumptions, and anything that remains unverified.

Never run the automated test suite against `devaura_lms`. The test bootstrap rejects any database other than `devaura_lms_test`.

## Sprint handoff rule

Before starting a new sprint:

1. Complete the current sprint QA gate.
2. Update [Sprint Status](docs/SPRINT_STATUS.md) with the branch, scope, and remaining QA.
3. Record the branch, migrations, services, environment variables, tests, deferred items, and known limitations in `docs/archive/SPRINT_<N>_HANDOFF.md`. Add it to the [archive index](docs/archive/README.md).
4. Start a fresh AI chat and instruct it to read `AGENTS.md` first.
