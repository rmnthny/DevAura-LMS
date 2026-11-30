# Backend Rules

Read [AGENTS.md](../AGENTS.md) before starting. Apply these rules to backend-only tasks. You may inspect UI files to understand what the browser sends and what the views expect.

## Files you may edit

- Use `app/` and `routes/` for controllers, requests, middleware, models, policies, services, jobs, and endpoints. Use `config/` and `bootstrap/` only when the task needs server configuration changes.
- Use `database/` for in-scope migrations, factories, and seeders. Coordinate schema changes with the database owner under [Project Rules](PROJECT_RULES.md). Use `tests/` for backend regression coverage when needed.
- Keep all Blade views and templates in `resources/views/` read-only, including email and PDF templates. Leave browser assets in `public/css/`, `public/js/`, `public/images/`, and `public/vendor/` outside backend-only edits. Keep HTML, CSS, and browser scripts in the frontend files.

## Preserve what the frontend depends on

- Keep existing route names, paths, methods, and accepted input names and values compatible with the current UI. Preserve the view names and variables, response fields and types, validation error keys, redirects, and flash keys that existing screens use.
- Enforce authorization, validation, and business rules in Laravel. Reuse existing Laravel and Spatie logic. Preserve CSRF protection, rate limits, active-account checks, audit logging, and transaction or locking behavior where used.
- Keep changes to PDF or Excel data in the backend. Hand off changes to Blade templates or visual layout to the UI owner.

## Verify and hand off

- Inspect your diff for out-of-scope files. Follow the verification gate in [AGENTS.md](../AGENTS.md), including focused tests and the full suite on `devaura_lms_test`.
- If a backend change requires different markup, a new form input, or other browser changes, record the affected screen and the old and new interface. Hand it off to the UI owner and preserve compatibility until both changes can ship together. For example, improve the report query while preserving the filters and view data the report screen uses.
