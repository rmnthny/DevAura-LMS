# UI and Frontend Rules

Read [AGENTS.md](../AGENTS.md) before starting. Apply these rules to UI-only tasks. You may inspect backend code to understand how a screen works.

## Files you may edit

- Use `resources/views/` for Blade layouts, components, pages, and presentation-only changes to email or PDF templates.
- Use `public/css/`, `public/js/`, and `public/images/` for styling, browser interactions, and images. Reuse the local Bootstrap assets in `public/vendor/` and keep the UI available offline.
- Keep application PHP in `app/`, `routes/`, `database/`, `config/`, `bootstrap/`, and `public/index.php` read-only. Leave server dependencies, environment files, and Laravel tests outside UI-only edits.

## Preserve how the UI connects to Laravel

- Keep route names, URLs, HTTP methods, form field names, query parameters, and submitted values compatible with the existing backend. Preserve `@csrf`, `@method`, validation error bindings, old input, and role or permission visibility checks.
- Use the view data and API responses Laravel already supplies. Limit Blade and JavaScript to rendering, display formatting, and browser interactions. Keep database queries, authorization, validation rules, workflow decisions, report totals, and writes in Laravel.
- Keep the public kiosk free of staff navigation and authenticated account information.

## Verify and hand off

- Inspect your diff for out-of-scope files. Check the affected screens on desktop and mobile, including the relevant form, error, and permission states. Follow the verification gate in [AGENTS.md](../AGENTS.md).
- If a screen needs a new field, endpoint, permission, or view variable, record the screen, the existing behavior, and the exact backend change needed. Hand it off to the backend owner. For example, rearrange report filters and export buttons using the parameters Laravel already accepts. Request backend work for a new report filter.
