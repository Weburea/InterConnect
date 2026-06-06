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

---

## [0.3.0] - 2026-06-06

### Added
- Implemented production-ready landing page view (`frontend/landing/index.php`) and mapped it to `HomeController`.
- Created modular, reusable layout sections under `frontend/landing/components/`:
  - `hero.php`: Implemented typography tokens, responsive buttons, and hero image.
  - `statistics.php`: Created structured active statistics banner.
  - `features.php`: Built a two-column detail section with Cap/Briefcase/Users icon list.
  - `opportunities.php`: Designed 3-column interactive role cards (UX, Digital Marketing, Backend).
  - `testimonials.php`: Styled success stories section with star ratings and user info.
  - `pricing.php`: Created three-tier subscription plan cards (Free, Pro, Premium).
  - `cta.php`: Implemented global footer call-to-action banner.
- Upgraded shared layout components:
  - `navbar.php`: Integrated Alpine.js responsive hamburger toggle menu.
  - `footer.php`: Restructured with multi-column legal/resources links and social indicators.
- Downloaded and saved target design schema (`landing_page_design.png`) locally for QA comparison.

