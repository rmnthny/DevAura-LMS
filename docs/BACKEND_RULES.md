# Backend Rules

Read [AGENTS.md](../AGENTS.md) in the repository open in VS Code before starting.

**Ramon Anthony V. Dela Fuente is the only backend editor.** AI assistants may make backend changes only at his direction. The team can inspect backend code, run verification, and report issues. Shaina Cuevas implements any UI work identified during backend QA.

## Files you may edit

- Ramon Anthony owns `app/` and `routes/` for controllers, requests, middleware, models, policies, services, jobs, and endpoints. Server configuration in `config/`, `bootstrap/`, and `public/index.php` also belongs to the backend.
- Ramon Anthony implements in-scope database migrations, factories, seeders, and backend tests. Coordinate schema design with Kyle E. Mata under [Project Rules](PROJECT_RULES.md).
- Keep all Blade views and templates in `resources/views/` read-only, including email and PDF templates. Leave browser assets in `public/css/`, `public/js/`, `public/images/`, and `public/vendor/` outside backend-only edits. Keep HTML, CSS, and browser scripts in the frontend files.

## Preserve what the frontend depends on

- Keep existing route names, paths, methods, and accepted input names and values compatible with the current UI. Preserve the view names and variables, response fields and types, validation error keys, redirects, and flash keys that existing screens use.
- Enforce authorization, validation, and business rules in Laravel. Reuse existing Laravel and Spatie logic. Preserve CSRF protection, rate limits, active-account checks, audit logging, and transaction or locking behavior where used.
- Keep changes to PDF or Excel data in the backend. Hand off changes to Blade templates or visual layout to the UI owner.

## Verify and hand off

- Inspect your diff for out-of-scope files. Follow the verification gate in [AGENTS.md](../AGENTS.md), including focused tests and the full suite on `devaura_lms_test`.
- Hand markup, browser input restrictions, and other UI changes to Shaina. Record the affected screen, the expected input or output, and the current contract so the two changes can ship together.
