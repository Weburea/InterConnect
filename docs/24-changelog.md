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

---

## [0.4.0] - 2026-06-07

### Changed
- Replaced the primary website theme color with a premium blue (`#2563eb`) in `tailwind.config.js`.
- Cleaned and replaced all orange styling classes with matching blue classes across all components (`hero.php`, `features.php`, `opportunities.php`, `testimonials.php`, `pricing.php`, `cta.php`).
- Recompiled tailwind CSS styles to output directory, eliminating all residual orange styles.
- Updated `testimonials.php` layout to support a responsive 3-column grid layout on desktop, adding a new card for **Jonathan Davis** (initials **DJ**) with a custom blue rounded container, and styling other testimonial avatars to blue.
- Refined `pricing.php` subscription plan:
  - Expanded feature checkmark lists for Free, Pro, and Premium packages.
  - Set Free and Premium plan CTA buttons to outline blue styles.
  - Named the Pro plan action button "Upgrade to Pro" and styled it with a solid blue configuration.
  - Colored all checklist item icons blue (`text-blue-600`).

---

## [0.5.0] - 2026-06-07

### Added
- Implemented the production-ready Browse Internships page layout (`frontend/landing/internships.php`).
- Designed a responsive top search block with fields for Keyword/Role, Location, Category dropdown, and a solid blue "Search" button.
- Designed a side filter menu panel featuring Remote Preferences (Fully Remote, Hybrid) and Commitment types (Full-time, Part-time).
- Added an alert subscription card styled with a light blue banner and toggleable "Enable Alerts" button.
- Populated a 2x2 grid containing 4 mock internship cards (Nexura, Airbnb, WellSpring Care, BrightWave) equipped with categories, titles, tags, and apply hooks.
- Integrated Alpine.js for client-side search, location, dropdown, checkbox, and radio filter updates in real-time.
- Compiled all newly created stylesheet classes into the target CSS bundle.
## [0.5.1] - 2026-06-07

### Added
- Created a core utility file `backend/Core/helpers.php` defining `url()` and `asset()` helper functions.
- Integrated the helpers into the main controller router and entry point (`public/index.php`).

### Changed
- Updated all absolute layout paths, image paths, and routing links in `navbar.php`, `footer.php`, `hero.php`, `opportunities.php`, and `features.php` to use `url()` and `asset()` helper functions, enabling subdirectory hosting compatibility.

## [0.5.2] - 2026-06-08

### Added
- Added `.htaccess` in the `public/` directory for front controller URL rewriting, solving 404 routing errors on Apache under subdirectory environments.

### Changed
- Re-structured `navbar.php` and `footer.php` navigation links to match the target design structure ("Find Internships", "How It Works", "For Employers", "Success Story").
- Relabeled navbar button actions to "Login" and "Sign Up".
- Added dynamic PHP path matching in `navbar.php` to highlight active links (e.g. blue bottom border under "Find Internships" when browsing).
- Redesigned the search bar UI in `internships.php` with styled keyword, location inputs, and a custom Alpine.js category selector.

## [0.5.3] - 2026-06-08

### Fixed
- **Category dropdown clipping bug**: The dropdown panel on the Browse Internships page was being visually clipped by the grid container's implicit overflow boundary, causing only 2 of 5 options to be visible.
  - **Root cause**: The `absolute`-positioned dropdown was anchored inside a CSS Grid cell; the browser clamped its visible area to the cell's bounding box.
  - **Fix**: Switched the dropdown panel to `position: fixed` using a `getBoundingClientRect()`-based Alpine.js `toggle()` method to compute the correct viewport-relative coordinates on each open. This escapes all overflow and stacking-context boundaries entirely.
  - Also added `overflow: visible` inline to the search bar wrapper as a secondary safeguard.

## [0.6.0] - 2026-06-08

### Added
- **Internship Detail Page** (`frontend/landing/internship-detail.php`): Full detail view built from the Stitch reference design:
  - Breadcrumb trail (Internships › Category › Sub-category)
  - Job title, company, location, work-mode pill, and tag badges (REMOTE / FULL-TIME / INTERNSHIP)
  - Role Overview with multi-paragraph body text
  - Key Responsibilities block (blue checkmark list inside a gray-tinted card)
  - "What We're Looking For" 2×2 grid of requirement cards with SVG icons
  - Program Benefits list + Application Window side-by-side section
  - Sticky right sidebar: salary range, Apply Now CTA, Save for Later button, Quick Stats (Applicants / Posted / Level), Share Role icons (copy link, email, native share)
- **Route**: `GET /internship/{slug}` → `InternshipController::show()`.
- **Controller**: `InternshipController::show(array $params)` with mock datasets for `senior-product-design-intern` and `software-engineer-intern`.

### Changed
- Updated internship card Apply button on `/internships` listing from a static `<button>` to an Alpine.js-bound `<a>` linking to `/internship/{slug}`.
- Added `id` (slug) field to all four mock internship objects in the Alpine.js data array.

## [0.6.1] - 2026-06-08 — Hotfix

### Fixed
- **Internship detail page broken layout**: `lg:col-span-8` and `lg:col-span-4` are not present in the compiled `style.css`. Switched to `lg:col-span-9` (content) + `lg:col-span-3` (sidebar), which ARE confirmed in the compiled Tailwind output. Sidebar now renders correctly beside the main content column.
- **Sticky sidebar `top-24` missing**: `top-24` is not in compiled CSS. Replaced with `style="top: 5.5rem;"` inline to ensure sticky positioning works without Tailwind purge issues.
- **Apply button showing literal `\n` characters**: Previous edit escaped newlines as `\n` string literals inside a JSON `ReplacementContent` field, which wrote raw backslash-n characters into the PHP file. The template string was rewritten as proper multiline HTML, resolving the rendered `\n Apply\n` display bug.

## [0.6.2] - 2026-06-08 — UI Polish

### Changed
- **Company Logo**: Increased the size and prominence of the company initials logo in the Internship detail page header (`h-12 w-12 text-xl` from `h-7 w-7 text-sm`).
- **Location Redundancy**: Removed the redundant secondary location and work mode sub-row (`Lagos, NG (Hybrid)`) under the company name, as the tags section already accommodates these details.
- **Share Role Section**: Aligned the "Share Role" label horizontally with its social icon buttons using a flex row with `justify-between` to remove unnecessary vertical spacing and better match the design reference.

## [0.6.3] - 2026-06-08 — UI Tooltip Fix

### Changed
- **Share Tooltips**: Replaced the default, unstyled browser `title` attributes on the "Share Role" buttons (Copy Link, Email, Native Share) with professionally designed, custom CSS tooltips using Tailwind's `group-hover` and absolute positioning. Refined the tooltip design to use a light theme (`bg-white text-gray-700`) with fully rounded corners (`rounded-full`) and subtle shadows to ensure it looks highly professional and distinct from the dark/square native tooltips.

## [0.6.4] - 2026-06-08 — Tooltip Interaction Fix

### Fixed
- **Tooltip Visibility**: The custom Tailwind `group-hover` tooltips were failing to display because those specific utility classes were likely pruned from the compiled `style.css` during the build process since they were never previously used.
- **Dynamic Interaction**: Re-implemented the tooltips using Alpine.js (`x-data`, `@mouseenter`, `@mouseleave`, `x-show`) to guarantee visibility without relying on uncompiled CSS pseudo-classes. Additionally, added dynamic text feedback so the tooltip instantly switches to read "Copied!" when the user clicks the "Copy link" button.

## [0.6.5] - 2026-06-08 — Tooltip Typography Fix

### Fixed
- **Tooltip Text Wrapping**: Fixed an issue where the tooltip text (e.g., "Copy link") was wrapping onto multiple lines inside the circular boundary, creating an awkward shape. Added `whitespace-nowrap` to force single-line rendering.
- **Tooltip Alignment**: Added `left-1/2 -translate-x-1/2` to perfectly center the tooltips horizontally above their respective icons instead of being left-aligned by default.

## [0.6.6] - 2026-06-08 — Tooltip Positioning Fix

### Fixed
- **Tooltip Clustering**: Moved the tooltip position from the top (`bottom-full mb-2`) to the bottom (`top-full mt-2`) of the icons. This prevents the tooltips from overlapping and visually cluttering the 'Share Role' section's surrounding components when activated.

## [0.6.7] - 2026-06-09 — Brand and Content Polish

### Changed
- **Primary Color Update**: Updated `tailwind.config.js` to set the primary color utility to `#4F47E6` (Indigo 600) based on new design specs.
- **Global Theme Migration**: Automatically replaced all `blue-` color classes (e.g., `text-blue-600`, `bg-blue-600`, `hover:bg-blue-700`) across all frontend PHP files with their `indigo-` equivalents to establish the new `#4F47E6` primary brand color project-wide.
- **Internship Detail Static UI Data**: Refactored the work-type tags to a static configuration showing `Remote`, `Internship`, and `Full-time` at the top of the internship details.
- **Compensation Display**: Changed the compensation field to statically display `Monthly Compensation` and `$3,000` to simplify the UI block, according to instructions avoiding dynamic mock arrays for this block.

## [0.6.8] - 2026-06-09 — Footer & CTA Subscription Polish

### Changed
- **Footer Structure & Copy**: Set the copyright year to 2020 and styled the "InternConnect" brand name using the main `text-primary` color. Removed "Made in Nigeria" from the footer.
- **Footer Social Links**: Updated the social media suite to include X (formerly Twitter), LinkedIn, Instagram, and Facebook. Removed the GitHub icon, keeping only appropriate enterprise/social platforms.
- **CTA Section Rebuild**: Replaced the "Join as Student" / "Join as Employer" dual button layout in the main CTA block (`Ready to curate your future?`) with a unified email subscription form.
- **CTA Form Design**: Implemented a dark theme inline input form matching the design reference, featuring a transparent email input, white placeholder text, and a white `Subscribe` button. Added an anti-spam disclaimer underneath.

## [0.6.9] - 2026-06-09 — Authentication Page Polish

### Changed
- **Auth Page Polish**: Aligned Login and Register pages with design system typography (Inter) and high-fidelity mockups.
- **Split Screen Presentation**: Structured right-hand presentation panels on both login and register views to use a 50/50 desktop split screen.
- **Plant Visual Asset Integration**: Restructured styling in `login.php` and `register.php` right panels to render the plant image (`plant.png`) blended dynamically with a dark blue gradient backdrop overlay, matching the high-fidelity branding reference.

## [0.7.0] - 2026-06-09 — Application Flow Layout Fix

### Fixed
- **Application Form Redundant Layout**: Removed redundant `ob_start()` and direct `navbar` / `footer` `require` calls from `frontend/candidate/application.php`. The core layout wrapper now successfully inherits these elements globally via `Controller::renderView()`, preventing duplicated header and footer elements.
- **Application Form Theming**: Replaced custom `#435E8F` hex colors in the Candidate Application form with Tailwind's dynamically compiled `bg-primary`, `text-primary`, and `hover:bg-primary-hover` variables to match the Indigo `#4F47E6` global site theme. Corrected the navy text `#071A35` to use standard `text-primary-text` referencing the Tailwind config.

## [0.7.1] - 2026-06-10 — Tailwind CSS Safelist Fix

### Fixed
- **Missing Hover/Focus Utilities**: Added a `safelist` array to `tailwind.config.js` to prevent Tailwind's JIT purger from stripping custom brand color variants (`hover:bg-primary-hover`, `focus:ring-primary`, `hover:bg-primary-light`, `hover:text-primary`, `active:scale-95`, `disabled:opacity-50`, `disabled:cursor-not-allowed`, `group-hover:bg-primary/10`) that are used throughout the frontend but were absent from compiled `style.css`, causing button hover states and form focus rings to not render.
- **Tailwind Rebuild**: Re-ran `npx tailwindcss` build to compile all safelisted variants into the CSS output.

---

## [0.8.0] - 2026-06-10 — Application Module Backend Integration

### Added
- **`CandidateController`** (`backend/Controllers/CandidateController.php`): New controller with `submitApplication()` method handling `POST /apply/{slug}`. Includes full server-side validation (phone, cover letter length ≤ 2000 chars, resume file size ≤ 5MB, file type whitelist: PDF/DOCX/RTF). Documented with `TODO` markers for database, file storage, AI parsing, and email notification integration.
- **POST Route**: Registered `POST /apply/{slug}` → `CandidateController::submitApplication` in `backend/routes.php`.
- **`application-success.php`** (`frontend/candidate/application-success.php`): New animated confirmation screen rendered after successful application submission. Displays application summary (company, role, submitted timestamp, resume name, status badge), a 3-step "What happens next?" timeline, and CTA buttons to browse more roles or return home. Animated with Alpine.js entrance transitions and a pulsing success badge.
- **Form Wiring**: Wired `frontend/candidate/application.php` form to `POST` with `enctype="multipart/form-data"`. Added `name` attributes to all fields (`phone`, `email`, `full_name`, `cover_letter`, `resume`). Added a CSRF token placeholder hidden field for future session-based token integration.

### Changed
- **`InternshipController::apply()`**: Added `id`, `slug`, and `slug` variable to the view data passed to the application template so the form's `action` URL can be dynamically constructed.

