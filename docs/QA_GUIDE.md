# Devaura-LMS QA Guide

Use this guide to plan QA, reproduce findings, verify fixes, and record acceptance. Read the [working agreement](../AGENTS.md), [Sprint Status](SPRINT_STATUS.md), [Project Rules](PROJECT_RULES.md), and the applicable [backend](BACKEND_RULES.md) and [frontend](UI_RULES.md) rules first. Use the [requirements matrix](REQUIREMENTS.md) and [diagram crosswalk](DIAGRAMS.md) to trace coverage. Confirm current sprint scope before applying suggestions from screenshots, demos, or archived handoffs.

## Before testing

1. In the VS Code terminal for the intended checkout, run `git rev-parse --show-toplevel`, `git branch --show-current`, and `git status --short --branch`. Compare the branch with Sprint Status and preserve existing changes. Confirm any local server is serving that same checkout.
2. Record the affected feature, expected behavior, account role, configuration, and test data. Reproduce the reported behavior before changing code when possible.
3. Run automated tests exclusively against MySQL `devaura_lms_test`. Use synthetic records in `devaura_lms_demo` for state-changing manual rehearsals and follow the [defense walkthrough](SPRINT_5_DEMO.md). Keep real records, credentials, and personal information out of screenshots, test fixtures, and shared reports.
4. Route defects by ownership. Ramon Anthony owns Laravel, server configuration, migrations and backend tests. Shaina owns Blade, CSS, JavaScript, and other browser assets. Kyle reviews schema design changes. Kristine tracks QA and records acceptance. Follow the [team workflow](TEAM_WORKFLOW.md) for cross-layer handoffs.

## Backend QA

- Exercise the normal route for each operation and test the response, validation fields, database changes, and audit record where applicable. Include authorized, unauthorized, invalid, empty, and boundary inputs.
- Check access at the route and server layers. Compare default and edited grants with fixed role requirements. Verify access to individual records and exports as well as module entry points.
- Verify session handling, active-account checks, CSRF, rate limiting, escaped output, and parameterized database queries. Preserve form fields, response fields, redirects, and validation keys that existing screens depend on.
- For operations involving multiple writes, verify that a failed step leaves consistent state. Check duplicate submissions, retries, and competing changes where the workflow uses transactions or locks.
- Use Postman or Apidog against the local QA environment to verify applicable methods and response codes, including validation and authorization failures. Record the actual expected response for each route, including redirects for browser forms.

## Frontend QA

- Run the real browser workflow from navigation through submission. Check keyboard use, focus, labels, desktop and narrow layouts, and the available, empty, error, and success states.
- Compare browser constraints with server validation. Try valid data that was previously blocked, confirm required fields and defaults, and verify that rejected input produces useful feedback without losing the user's work.
- Verify confirmation and cancellation, duplicate-click behavior, permissions in menus and actions, and the correct destination after submission. Open generated PDF and Excel files and inspect print output where applicable.
- Verify local assets work offline. Use a dedicated browser profile on the public kiosk and check that staff tabs, history, and cookies stay outside that profile.

## Database QA

- Review schema changes with Kyle. Check migrations on a clean test schema and on representative existing data when upgrade behavior is affected. Verify foreign keys, uniqueness, nullability, defaults, and relevant indexes.
- Compare affected rows before and after success, validation failure, and retries. Check related records, audit entries, archive and restore behavior, and retention of linked history.
- Verify dates and time boundaries with the Manila business clock. For imports and queued jobs, verify row counts, duplicate handling, transaction outcomes, and worker retries with synthetic data.
- Confirm the active database before migrations, seeds, or fixture resets. Use only the dedicated schema for the intended test or rehearsal.

## Feature checklist

| Feature | Verify |
| --- | --- |
| Authentication and accounts | Email login, pending-account OTP, rate limits, locked accounts, logout, profile updates, and access to personal records. |
| Roles and permissions | Matrix individual and all-role save/reset, password confirmation, locked Head Librarian grants, grant changes on routes and navigation, Faculty-only Admin, Student-only Staff, and single Head Librarian transfer. |
| Members, personnel, and schedules | Manual and bulk provisioning, duplicate reference numbers, QR cards, Staff assignments, schedule scope, and protection of member details. |
| Book Management | Add and edit validation, optional ISBN with terminal ISBN-10 X, publication date, one Available copy by default, 1–50 copies, unique copy QR values, author and publisher validation, catalog filters, imports, and QR labels. Recheck browser input rules and confirmation flows on the actual screens. |
| Archive and inventory | Head Librarian access, archive and restore, blocked removal of linked records, individual inventory checks, and audit entries. Follow current sprint scope for inventory sessions and repair workflows. |
| Attendance and kiosk | Member QR/reference entry, visitor purpose at time-in, visitor email at time-out, duplicate visits, staff shift coverage, assisted entry, audited Force Time Out, origin isolation, and separate browser profiles. Check both the applicable local setup and the documented two-port setup when kiosk or routes change. |
| Circulation and notifications | Exact copy selection, normal/damaged/lost returns, three-day Manila due date, overdue checkout restriction, replay handling, inbox notices, and mail worker and scheduler behavior. |
| Dashboards, reports, and Audit Trail | Role access, personal history isolation, Manila date filters, totals and record counts, filter preservation, PDF and Excel parity, print, and audit actor and event details. |
| Demo readiness | Rehearse the documented synthetic flow from kiosk opening through circulation and reports. Check role switches, offline assets, and fixture counts against the walkthrough. |

### Member Management findings

- [x] Confirmed the current edit rules. Authorized managers can edit first and last names, optional middle initial, email, membership type, and the corresponding reference number. Students require a 12-digit LRN. Faculty require a seven-digit employee number and a department. Email and reference number must be unique, including across archived accounts.
- [x] Confirmed restricted edits. The directory blocks editing the Head Librarian and requires the role-management grant to edit personnel. A personnel assignment must be removed before changing membership type. The update endpoint can accept active, inactive, or locked status for an eligible account. Pending accounts must complete email verification before a status change.
- [ ] Standardize name examples on the Add Member form using the shared name fields. Verify the placeholders on all screens that use those fields.
- [ ] Label the edit action **Update Member** and add confirmation. Cancel should leave the form intact. Confirm should submit the existing update route, with validation errors still displayed beside their fields.
- [ ] Provide a **Back to Member Directory** action on the directory QR card for viewers with directory access. Verify the personal QR card still works for members. The floating QR card is a design suggestion for frontend review.

The focused Member Management, Bulk Import, and Auth/OTP baseline passed 32 tests with 354 assertions on devaura_lms_test. The open browser findings belong to Shaina under the frontend ownership rules.

### Personnel Management findings

- [x] After Staff is revoked, Archive Restore keeps the Student account and archived personnel profile unchanged and directs the Head Librarian to Role Assignments. Password-confirmed Staff reassignment reactivates the same profile.
- [x] The schedule backend requires a valid personnel member, day, and period. It checks the actor's scheduling permissions and rejects duplicate periods and Whole Day conflicts.
- [ ] Add unselected **Select Personnel**, **Select Day**, and **Select Shift** placeholders on the new duty schedule form. When editing, show the saved personnel member, day, and period. The role assignment dropdown should show the account's current role where it is an available option.
- [ ] Confirm before creating or updating a duty schedule. Rename **Save changes** to **Update Schedule** and consolidate the duplicate **Manage** and **Edit this schedule** controls. Check that editing and deleting remain distinct actions.
- [ ] Confirm which days the library operates before restricting new duty schedules to weekdays. The current reference data includes Saturday and Sunday. If weekdays are approved, agree how existing weekend schedules should appear and be managed before changing validation.
- [ ] Verify the frontend changes with synthetic accounts, including the Archive Restore message and the reassigned role in both the directory and the member session.

### Member Book Lookup findings

- [x] Student and Faculty lookup groups active physical copies by title, ISBN, and genre before pagination. For books without an ISBN, title and genre identify the group. Different ISBNs remain separate.
- [x] A row is **Available** while at least one active copy is Available and **Unavailable** otherwise. Verify that archived copies do not count and that the two status filters use group availability. Verify that staff still search and act on individual copies.
- [ ] In the Student and Faculty view, show only Title, ISBN, Genre, and Status. Remove the Copies column and change the pagination summary to count book entries. Verify the Unavailable badge and both status filters in the browser.

### Archive findings

- [ ] Add a confirmation before the existing Restore action for Books, Members, Personnel, and Accounts. Cancel should leave the record archived. Confirm should submit the current restore request and show the existing success or validation message. Shaina owns the browser interaction.
- [x] Confirmed the current policy. The Head Librarian can manually delete eligible archived members after confirmation. Records linked to protected library history must be retained. Staff role restoration continues through password-confirmed Role Assignments.
- [ ] Obtain a product decision before expanding manual permanent deletion to Books, Personnel, or Accounts. Define which linked loans, attendance records, schedules, and accounts block deletion and how the existing six-month cleanup rule applies. Keep the current eligibility rules until that scope is approved.

### Login page findings

- [x] Login and OTP guest routes send no-store cache headers. An authenticated request to Login redirects to the catalog or profile according to access. The HTML login POST redirects after success, and failed validation leaves the password out of the session's old input.
- [x] Live HTTP checks verified the staff login cache header, the guest redirect from the protected catalog, and the kiosk login redirects on the single-port and two-port origins.
- [ ] Add sign-in progress and success feedback using the existing login flow. Show success only after authentication and handle the pending-OTP and failed-sign-in states separately.
- [ ] With a synthetic account, reveal the password, sign in, and use Back in each supported browser. Check bfcache restoration and saved-password autofill separately. Clear and re-mask the password on a restored login form, revalidate the session on restoration, and verify the protected page is inaccessible after logout.

### Inventory Management findings

- [x] Inventory recording trims and uppercases the submitted Book QR code, validates the BK-XXXX-XX or legacy UUID format, and rejects unknown or archived copies. Physical checks preserve the existing loan and repair safeguards.
- [x] Inventory and Book Management use the same copy status. Book Management condition changes now appear in the Inventory activity list with the actor and previous and new conditions. Reports continue to count only physical inventory checks.
- [x] The catalog Copies count excludes Lost copies. Lost copies remain visible with their status, and Inventory totals retain the Lost category for reconciliation.
- [ ] Apply uppercase input behavior in the browser. Render the absolute Manila date and time using the activity's occurred_at value in the When column. Label the activity list and entries so staff can distinguish physical checks from Book Management updates.

### Attendance Monitoring findings

- [x] The staff-origin kiosk link redirects to the configured public origin. With one server on port 8000, use kiosk.localhost:8000/kiosk. The two-port kiosk at 127.0.0.1:8001/kiosk requires a separate listener or the Composer launcher. Live checks returned HTTP 200 on both kiosk origins with their corresponding configuration.
- [x] Public and assisted attendance validate the registered-account input as a 12-digit LRN, seven-digit employee number, UBNHS QR value, or legacy UUID. The lookup still checks that the account is active and eligible for the requested flow.
- [x] Visitor time-in rejects numbers and unsupported punctuation in names and enforces the optional middle-initial format. The server rejects an end date earlier than the start date and accepts same-day ranges.
- [ ] Verify the kiosk button in the browser as Head Librarian and Assigned Teacher under eligible coverage. Use a separate kiosk profile and synthetic attendance records.
- [ ] Improve the assisted attendance layout and display noticeable field validation in the shared frontend pattern. Match browser input constraints to the server and keep valid email addresses and visit purposes usable.
- [ ] Keep the viewport at Attendance records when applying filters and constrain the Through date picker with the selected From date. Retain the server validation for direct submissions.

### Book Borrowing, Book Returns, and logout findings

- [x] The protected checkout GET supports JSON search through member_query and book_query. Search by member name, reference, or QR and by book title, ISBN, or copy QR. The existing checkout POST still requires an exact member and physical copy and revalidates eligibility.
- [ ] Wire the checkout inputs to the shared search results and remove the redundant search panel. Verify that a title match with several copies requires explicit selection and that scanning or typing a QR still works.
- [ ] Verify Book Returns in light and dark modes, including cards, input contrast, empty results, validation, and return outcomes.
- [x] Logout invalidates the application session and rotates the CSRF token even when the profile-edit grant is removed. A fresh login response has no previous session login input.
- [ ] Verify the form after logout and browser Back with a synthetic account. Check restored form values and saved-password autofill separately, especially on shared terminals.

## Whole-system QA record

The PostOral checkout was verified on December 6, 2026. Automated tests used `devaura_lms_test`. Live HTTP workflow checks used the isolated `devaura_lms_demo` schema, populated by the guarded demo seeder. No live member or attendance data was changed.

### Fixed and verified

- Roles with edited grants receive a landing page they can access. The catalog and profile remain the usual destinations. The dashboard or Notifications provides a fallback when those grants are removed.
- Partial JSON Matrix updates preserve roles omitted from the request. Use an explicit empty permission array to clear a submitted role. The server rejects an empty Matrix payload and unsupported role keys. The current full browser form treats an omitted unchecked role as empty, so use an individual role form to clear grants when the full form has no checked permissions.
- Book Management rejects setting a copy to Borrowed without an open loan. Complete checkout through Circulation. Existing loans and inventory condition checks retain their rules.
- The demo seeder uses normal member QR values and updates only its earlier demo-specific QR values. The kiosk accepted a seeded member's QR during the HTTP rehearsal.

### Verification evidence

| Area | Checks completed |
| --- | --- |
| Automated regression | The focused Auth/OTP, Role Permissions Matrix, role management, inventory, and circulation suites passed 51 tests with 664 assertions. The complete suite passed 125 tests with 1,502 assertions. |
| Local HTTP | Staff login and protected-route redirects passed on port 8000. The single-port public kiosk and a temporary two-port kiosk on port 8001 returned HTTP 200. |
| Live demo and role checks | The synthetic rehearsal checked 18 Head Librarian screens, six Assigned Teacher screens, six Student screens, and nine denied Student requests. It exercised kiosk coverage and QR/visitor attendance, overdue checkout rejection, checkout, normal/damaged/lost returns, inventory checks, inbox, report previews, PDF/XLSX file formats, Audit Trail filtering, and logout. |
| Database and jobs | Fresh demo migrations and seeding passed. The scheduler listed circulation notices and archive cleanup. A circulation scan and the member-mail worker ran on the demo schema with the array mailer. The worker emptied the queue and reported no failed jobs. |
| Repository and runtime | Pint, the whitespace check, Composer platform requirements, and the namespace/file layout check passed. The two legacy model aliases were retained. Composer validation passed with a warning about the exact Activitylog version pin. Strict Composer validation treats the warning as a failure. |

### Open acceptance items

- Shaina owns the open frontend items in the module checklists. Verify confirmations, search wiring, dark mode, browser history and autofill, and responsive layouts with synthetic accounts. The public About preview layout references `public/js/public-about.js`, which is missing. Confirm whether that preview should load the script or drop the reference.
- Verify the Role Permissions Matrix in a browser, including the all-unchecked state and clarity of feedback. Recheck PDF print layout and the dedicated kiosk device. The HTTP rehearsal verified server responses and download formats.
- Team Postman or Apidog sign-off, hosted CI, real SMTP delivery, and team acceptance remain open. Weekday-only scheduling and expanded permanent deletion still require product decisions.
- The demo schema contains the synthetic rehearsal's circulation and attendance history. Follow the [defense walkthrough](SPRINT_5_DEMO.md) if a fresh rehearsal baseline is needed.

## Verification and closeout

1. Run focused tests for the affected module. For Book Management, use `php artisan test --compact --filter 'SprintTwoInventoryTest|BulkImportTest'`.
2. Run `php artisan test --compact` against `devaura_lms_test`, then `php vendor/bin/pint --test` and `git diff --check`.
3. For kiosk or route changes, verify real HTTP behavior on staff port 8000 and kiosk port 8001 without modifying live attendance. When the checkout also uses single-port local URLs, record the results for `localhost:8000` and `kiosk.localhost:8000` separately.
4. Complete the applicable browser and Postman or Apidog checks. Record CI status and Kristine's acceptance in the sprint handoff. Follow the branch rules in the working agreement.

### Finding record

- **Feature and owner** — Screen or endpoint, affected layer, and assigned owner.
- **Environment** — Branch, working-tree state, browser or client, database, account role, and relevant service URLs.
- **Reproduction** — Synthetic inputs, steps, expected outcome, actual outcome, and sanitized evidence.
- **Verification** — Exact commands or manual checks, result, test and assertion counts where available, and any checks still open.
- **Status** — Use Pass, Fail, Blocked, or Pending for each check. Record manual acceptance separately from automated results.
