# Student Management System (SMS)

A Laravel web application for managing students, courses, grades, and attendance. It includes authentication with **admin** and **student** roles: admins manage records from a dashboard; students view and update their profile.

## Features

- **Public**: Home page; user registration and login (guests only).
- **Admin** (authenticated, `admin` role): Dashboard with student creation and listings; full CRUD for students, courses, grades, and attendance; assign students to courses.
- **Student** (authenticated, `student` role): Profile page with update.
- **All authenticated users**: Logout.

## Tech stack

- **PHP** 8.2+
- **Laravel** 12
- **Database**: MySQL by default (see `.env.example`); SQLite supported for local development.
- **Sessions, cache, and queue** default to the `database` driver in `.env.example` (migrations include `sessions`, `cache`, and `jobs` tables).
- **Frontend**: Blade templates with static assets under `public/css` and `public/js`. Node.js, Vite, and Tailwind are included for the standard Laravel frontend toolchain (`npm run dev` / `npm run build`); the main layout currently loads compiled/static CSS from `public/css/style.css`.

## Prerequisites

- PHP 8.2+ with required Laravel extensions (e.g. `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) and npm (needed for `composer run setup` and `composer dev`)
- **MySQL** (or another database Laravel supports), **or** SQLite for a file-based database

## Installation

### Quick setup

From the project root:

```bash
composer run setup
```

This runs `composer install`, creates `.env` from `.env.example` if missing, generates `APP_KEY`, runs migrations (`--force`), installs npm dependencies, and runs `npm run build`.

Ensure your database exists and `.env` points to it **before** running setup (see [Database configuration](#database-configuration)).

### Manual setup

1. Clone the repository and enter the project directory.

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create the environment file:

   - **Linux / macOS**: `cp .env.example .env`
   - **Windows (PowerShell or CMD)**: `copy .env.example .env`

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Configure your database in `.env` (see below).

6. Run migrations:

   ```bash
   php artisan migrate
   ```

7. (Optional) Install and build frontend assets if you use the npm toolchain:

   ```bash
   npm install
   npm run build
   ```

### Database configuration

**MySQL** (matches `.env.example`):

1. Create a database (e.g. `sms`).
2. Set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

**SQLite**:

1. Create an empty database file, for example `database/database.sqlite`.
2. In `.env`, use:

   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/database.sqlite
   ```

   Use the **absolute** path to the SQLite file. Comment out or remove MySQL-specific `DB_*` variables if your Laravel version expects only SQLite variables.

## Demo data (optional)

Seed the database with a demo admin, sample students, courses, a grade, and attendance records:

```bash
php artisan db:seed
```

| Account | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Sample student | `sarah.j@example.com` | `password` |
| Sample student | `m.chen@example.com` | `password` |

Factory-generated users use the same default password (`password`) unless changed in `database/factories/UserFactory.php`.

## Running the application

**Minimal (recommended for day-to-day UI work):**

```bash
php artisan serve
```

Then open [http://127.0.0.1:8000](http://127.0.0.1:8000) (or the URL shown in the terminal).

**Full development stack** (HTTP server, queue worker, log tail, and Vite dev server):

```bash
composer dev
```

Use this when you need hot module replacement for Vite-backed assets or background queue processing.

## Testing

```bash
composer test
```

or:

```bash
php artisan test
```

## Route map (named routes)

| Name | Method | Path | Middleware |
| --- | --- | --- | --- |
| `home` | GET | `/` | web |
| `login` | GET | `/login` | guest |
| — | POST | `/login` | guest |
| `register` | GET | `/register` | guest |
| — | POST | `/register` | guest |
| `logout` | POST | `/logout` | auth |
| `dashboard` | GET | `/dashboard` | auth, admin |
| `students.store` | POST | `/students` | auth, admin |
| `students.edit` | GET | `/students/{user}/edit` | auth, admin |
| `students.update` | PUT | `/students/{user}` | auth, admin |
| `students.destroy` | DELETE | `/students/{user}` | auth, admin |
| `courses.create` | GET | `/courses/create` | auth, admin |
| `courses.store` | POST | `/courses` | auth, admin |
| `courses.edit` | GET | `/courses/{course}/edit` | auth, admin |
| `courses.update` | PUT | `/courses/{course}` | auth, admin |
| `courses.destroy` | DELETE | `/courses/{course}` | auth, admin |
| `courses.assign` | GET | `/courses/{course}/assign` | auth, admin |
| `courses.assign.store` | POST | `/courses/{course}/assign` | auth, admin |
| `grades.create` | GET | `/grades/create` | auth, admin |
| `grades.store` | POST | `/grades` | auth, admin |
| `grades.edit` | GET | `/grades/{grade}/edit` | auth, admin |
| `grades.update` | PUT | `/grades/{grade}` | auth, admin |
| `grades.destroy` | DELETE | `/grades/{grade}` | auth, admin |
| `attendances.create` | GET | `/attendances/create` | auth, admin |
| `attendances.store` | POST | `/attendances` | auth, admin |
| `attendances.edit` | GET | `/attendances/{attendance}/edit` | auth, admin |
| `attendances.update` | PUT | `/attendances/{attendance}` | auth, admin |
| `attendances.destroy` | DELETE | `/attendances/{attendance}` | auth, admin |
| `profile` | GET | `/profile` | auth, student |
| `profile.update` | PUT | `/profile` | auth, student |

Authenticated users are redirected after login: admins to `dashboard`, students to `profile` (see `bootstrap/app.php`).

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
