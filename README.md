# WPiTV — Campus Media Portal Modernization

A full rebuild of **WPiTV / iTV**, the campus TV and digital media website of **STMIK Widya Pratama Pekalongan**. It replaces the old site with a fast, modern public portal and a role-based admin dashboard. It runs on **Laravel 12 + Livewire** and keeps the campus's existing MySQL database untouched.

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-4E56A6?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Tests](https://img.shields.io/badge/tests-816_passing-brightgreen)
![Status](https://img.shields.io/badge/status-in_active_development-orange)

> **Status:** in active development. Core public and admin features are built and covered by automated tests. Manual QA and production deployment are still in progress.

---

## Screenshots

> Add your own screenshots to `docs/screenshots/` with these file names, and they will show up here.

| Public homepage | Video / program page |
|---|---|
| ![Homepage](docs/screenshots/home.png) | ![Program page](docs/screenshots/program.png) |

| Admin dashboard | Visitor statistics |
|---|---|
| ![Admin dashboard](docs/screenshots/admin-dashboard.png) | ![Visitor statistics](docs/screenshots/visitor-stats.png) |

---

## My role

<!-- Edit this to match exactly what you did. -->
I designed and developed this modernization, covering the backend architecture, the Livewire components, the public UI in Tailwind and the restyled admin theme. I also wrote the access-control rules and the automated test suite, and documented the deployment process.

---

## Features

### Public website (Tailwind CSS)
- **Programs and videos.** Browse TV programs and watch episodes embedded from YouTube.
- **News.** Articles with rich-text content and SEO-friendly slugs.
- **Coverage requests ("Peliputan").** Anyone can request that the WPiTV crew cover an event, then check the request's status with a tracking code.
- **Agenda.** The crew's upcoming schedule.
- **TV Club.** Generations, members, production teams and the organization structure.
- **Global search** and a live **visitor counter**.

### Admin dashboard (Bootstrap 5 + Mazer, restyled)
- Full create, edit and delete for programs, videos, news, coverage requests, agenda, TV Club data, users and roles.
- **Visitor statistics.** Daily traffic charts with period filters (today, 7/14/30 days, this month or a custom range). Visitor IP addresses are never displayed.
- Quick status updates and modern detail modals for coverage requests.
- An agenda item can be created directly from an approved coverage request.
- Safeguards on deletes. For example, a program that still has videos cannot be deleted, and the last Super Admin cannot be disabled.

### Security and access control
- Login with username and password, and inactive accounts are blocked.
- **Role-based access control** with four roles: Super Admin, Admin Production, Admin News and TV Club. It is enforced through Laravel policies and re-checked on every Livewire action, not just by hiding menu links. See the [access matrix](docs/RBAC_ACCESS_MATRIX.md).
- Idle and absolute session limits, session revocation on password change, CSRF protection and request throttling.

---

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12, Eloquent ORM |
| Reactive UI | Livewire 4, Alpine.js |
| Public frontend | Blade + Tailwind CSS 3.4 |
| Admin frontend | Blade + Bootstrap 5.3 + Mazer admin template (custom theme) |
| Database | MySQL 8 (existing legacy schema) |
| Auth | Laravel Breeze, customized for username login |
| Build | Vite, with separate public and admin bundles |
| Quality | PHPUnit (816 tests, 2,946 assertions), Laravel Pint |

---

## Technical highlights

- **Working with a legacy database.** The production database already held years of content, so the app maps Eloquent models onto the existing tables (`ms_program`, `ms_news`, `ms_video`, `tr_perliputan` and others) without changing the schema or running destructive migrations.
- **Two frontends, one codebase.** The public site and the admin panel have separate Vite entry points and CSS. Each page loads only what it needs, and chart libraries load only on the statistics pages.
- **Tested.** 816 automated tests cover authorization (direct URL access and Livewire actions for every role), CRUD flows, YouTube URL parsing and visitor-statistics aggregation.

---

## Getting started

### Requirements
PHP 8.2+, Composer 2, MySQL 8, Node.js and npm.

### Setup

```bash
git clone https://github.com/erikksmaa/wpitv.git
cd wpitv
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set your database connection in `.env`:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wpitv
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=file
```

> ⚠️ This app runs against an existing database. **Do not** run `php artisan migrate:fresh` or `php artisan db:wipe`.

### Run

```bash
npm run dev          # or: npm run build
php artisan serve
```

- Public site: http://127.0.0.1:8000/
- Admin login: http://127.0.0.1:8000/login
- Admin dashboard: http://127.0.0.1:8000/admin

### Tests

```bash
php artisan test
```

---

## Documentation

- [Deployment guide](DEPLOYMENT.md) (Indonesian)
- [RBAC access matrix](docs/RBAC_ACCESS_MATRIX.md)
- [Project progress checklist](docs/PROJECT_PROGRESS_CHECKLIST.md)
- [Production checklist](docs/PRODUCTION_CHECKLIST.md)

---

Built for STMIK Widya Pratama Pekalongan.
