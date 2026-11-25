# Tasks for Today Management System

A Laravel 12 application for listing and managing daily tasks. The task list and informational pages are public. Creating, editing, updating, and archiving tasks require authentication.

## Requirements

- PHP 8.2 or newer
- Composer
- Node.js and npm
- SQLite or MySQL

## Setup

1. Install PHP dependencies:

   ```bash
   composer install
   ```

2. Create your local environment file. On macOS/Linux use `cp .env.example .env`; on Windows use `copy .env.example .env`.

3. Generate the application key:

   ```bash
   php artisan key:generate
   ```

4. Configure a database in `.env`. The example is set to SQLite. If you use SQLite and the file is missing, create `database/database.sqlite` before migrating. For MySQL, create a database and set `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`.

5. If Breeze is not installed yet, add it with its Blade views:

   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install
   ```

   Select **Blade** when the installer asks for a frontend stack. The current `routes/web.php` loads `routes/auth.php` automatically when that file exists. If Breeze is already installed in your current project, skip this step.

6. Install and build the frontend assets:

   ```bash
   npm install
   npm run build
   ```

7. Create the database tables and sample tasks:

   ```bash
   php artisan migrate --seed
   ```

8. Start the local server:

   ```bash
   php artisan serve
   ```

Open `http://127.0.0.1:8000`, register an account, then sign in to manage tasks.

## Task fields and behavior

- `title`: required text, up to 100 characters.
- `status`: `pending` or `done`.
- `is_archived`: boolean flag. Archived tasks are hidden from the public task list and remain in the database.
- A task-completed email is generated only when its status changes from a value other than `done` to `done`.

## Email configuration

The sample environment uses Laravel's `log` mail driver so no real email is sent. Set these values in `.env`:

```dotenv
MAIL_MAILER=log
TASK_NOTIFICATION_TO=recipient@example.com
```

After updating configuration, run `php artisan config:clear`. Mark a pending task as done and inspect `storage/logs/laravel.log` for the generated message. Editing a task that is already done should not create another message.

## Manual verification checklist

1. Open `/tasks` while signed out; the task list should load.
2. Try `/tasks/create` while signed out; Laravel should send you to login.
3. Sign in, create a task, edit its title, and change its status to `done`.
4. Confirm the email appears in `storage/logs/laravel.log`.
5. Edit the already-done task and save it again; no second completion email should appear.
6. Archive a task and confirm it no longer appears in `/tasks`.
7. Sign out and confirm `/tasks` is still viewable.

## GitHub and deployment notes

- Commit migrations and seeders so the database can be recreated.
- Do not commit `.env`, database credentials, `vendor/`, or `node_modules/`.
- Configure the hosted environment's database and mail settings separately from local `.env` values.
- Deploy the same code version that is in the submitted GitHub repository.
