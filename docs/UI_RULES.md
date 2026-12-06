# UI and Frontend Rules

Read [AGENTS.md](../AGENTS.md) in the repository open in VS Code before starting.

**Shaina Cuevas is the only frontend editor.** AI assistants may make frontend changes only at her direction. The team can inspect UI files, run verification, and report issues. Ramon Anthony V. Dela Fuente implements any server-side work identified during UI QA.

## Files you may edit

- Use `resources/views/` for Blade layouts, components, pages, and presentation-only changes to email or PDF templates.
- Use `public/css/`, `public/js/`, and `public/images/` for styling, browser interactions, and images. Shaina owns offline UI assets in `public/vendor/` and static pages and presentation assets in `public/`. Keep the UI available offline.
- Keep application PHP in `app/`, `routes/`, `database/`, `config/`, `bootstrap/`, and `public/index.php` read-only. Leave server dependencies, environment files, and Laravel tests outside UI-only edits.

## Preserve how the UI connects to Laravel

- Keep route names, URLs, HTTP methods, form field names, query parameters, and submitted values compatible with the existing backend. Preserve `@csrf`, `@method`, validation error bindings, old input, and role or permission visibility checks.
- Use the view data and API responses Laravel already supplies. Limit Blade and JavaScript to rendering, display formatting, and browser interactions. Keep database queries, authorization, validation rules, workflow decisions, report totals, and writes in Laravel.
- Keep the public kiosk free of staff navigation and authenticated account information.

## Verify and hand off

- Inspect your diff for out-of-scope files. Check the affected screens on desktop and mobile, including the relevant form, error, and permission states. Follow the verification gate in [AGENTS.md](../AGENTS.md).
- Hand new endpoints, server-side validation, permission enforcement, and view data changes to Ramon Anthony. Record the affected screen, the existing contract, and the change the UI needs.
