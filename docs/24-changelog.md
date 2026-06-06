# Changelog

All notable changes to the InternConnect project will be documented in this file.

The format is based on Keep a Changelog, and this project adheres to Semantic Versioning.

---

## [1.0.0] - 2026-06-03

### Added

- Initial codebase structure under `app/`, `config/`, `database/`, and `public/`
- Authentication system with Role-Based Access Control (RBAC)
- Documentation files for roadmap, system architecture, database design, and features
- Deployment guide and git workflow principles
- DeepSeek AI system integration for resume optimization and recommendations
- Paystack payment processing system integration
- Log files configuration for auditing, security, and errors
- SQL file management policy rules directing generated SQL files to the `sql/` directory

---

## [Unreleased]

### Planned

- Candidate job matching engine optimization
- Real-time messaging notification upgrades using WebSockets
- Automated interview calendar integration
- Multi-currency billing support

---

## [0.1.0] - 2026-06-06

### Removed
- Laravel framework and all Laravel-specific skeleton directories (`app/`, `bootstrap/`, `config/`, `routes/`, `storage/`, `tests/`, `vendor/`, `resources/`).
- Laravel-specific config files (`artisan`, `phpunit.xml`, `vite.config.js`, `composer.lock`, `package-lock.json`).

### Changed
- Updated `composer.json` and `.env`/`.env.example` to support a minimal, pure PHP environment.
- Restructured the project layout under Rule 15 (`design/`, `frontend/`, `backend/`, `api/`, `public/assets/`).

---

## [0.2.0] - 2026-06-06

### Added
- Plain PHP MVC core architecture (`backend/Core/` containing Database, Router, Controller, Model).
- Reusable layouts (`app.php` and `auth.php` under `frontend/shared/layouts/`).
- Reusable component templates (`navbar.php`, `footer.php`, `card.php` under `frontend/shared/components/`).
- Page view structures and controllers for Home (`index.php`), Internship Listing (`internships.php`), Login (`login.php`), and Register (`register.php`).
- Tailwind CSS configuration (`tailwind.config.js` and entry stylesheet `input.css`).
- Organized and renamed homepage asset images (`homepage_hero_illustration.png`, `homepage_feature_showcase.png`, and badge/margin icons).
