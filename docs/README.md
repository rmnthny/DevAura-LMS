# Devaura-LMS Documentation

## Start here

- [Local setup and services](../README.md) for installation, startup, and testing.
- [Sprint status](SPRINT_STATUS.md) for the current branch, release scope, and team QA.
- [QA guide](QA_GUIDE.md) for verification by layer and feature, defect handoffs, and sign-off evidence.
- [Defense walkthrough](SPRINT_5_DEMO.md) for the Laragon demo and synthetic records.

## Contributing

Work in the repository open in VS Code. Ramon Anthony V. Dela Fuente owns backend edits, and Shaina Cuevas owns frontend edits.

- [Repository working agreement](../AGENTS.md) for repository-wide instructions and verification.
- [Project rules](PROJECT_RULES.md) for roles, permissions, and implementation boundaries.
- [UI and frontend rules](UI_RULES.md) for Blade templates and browser assets.
- [Backend rules](BACKEND_RULES.md) for Laravel logic, database work, and backend tests.
- [Team workflow](TEAM_WORKFLOW.md) for ownership, reviews, and release checks.

## Repository layout

- `routes/` groups HTTP and console entry points by feature. `app/Http/` holds request validation, middleware, controllers, and response resources.
- `app/Services/` holds workflows such as circulation, attendance, import, and archive. `app/Models/` holds persistence and relationships. `app/Support/` holds shared rules and utilities.
- `database/` holds migrations, factories, and seeders. `tests/Feature/` exercises the application through its routes, services, and database.
- `resources/views/` holds Blade views. `public/css/` and `public/js/` hold browser assets, and `public/vendor/` supplies the offline frontend dependencies.
- `docs/` holds current guidance. Earlier sprint evidence and handoffs live in `docs/archive/`.

## References

- [Functional requirements](REQUIREMENTS.md) and [diagram crosswalk](DIAGRAMS.md).
- [Sprint archive](archive/README.md) for earlier handoffs and recorded QA.
