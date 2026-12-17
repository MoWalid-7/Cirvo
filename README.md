# Cirvo

Cirvo is a real-time virtual office and attendance platform for modern teams and live cohorts. It combines room presence, automated attendance, schedules, direct messaging, recordings, and timezone-aware reporting in one Laravel workspace.

## Features

- Phone-number authentication and company registration
- Virtual office rooms with live presence
- Real-time room chat and direct messages
- Schedule-aware attendance and grace-period tracking
- Late, present, absent, and excused attendance reports
- Member and role management for administrators
- Google Drive recording metadata support
- Laravel Reverb broadcasting
- Passkey and two-factor authentication support
- Responsive Livewire and Flux UI

## Technology Stack

- PHP 8.3+
- Laravel 13
- Livewire 4
- Laravel Fortify
- Laravel Reverb
- Tailwind CSS 4
- Vite / Vite Plus
- SQLite for local development
- Pest for automated tests
- PHPStan / Larastan
- Laravel Pint

## Requirements

- PHP 8.3 or newer
- Composer 2
- Node.js 20 or newer
- npm
- SQLite extension for PHP
- A supported local domain or localhost setup

For real-time features, Laravel Reverb must be running alongside the application.

## Local Setup

Clone the repository and enter the project directory:

```bash
git clone <repository-url>
cd cirvo
```

Install dependencies and prepare the application:

```bash
composer setup
```

The setup script installs PHP and JavaScript dependencies, creates `.env` when missing, generates the application key, runs migrations, and builds frontend assets.

If SQLite is not present, create the database file manually:

```bash
touch database/database.sqlite
php artisan migrate
```

On Windows PowerShell, use:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
```

## Environment Configuration

Copy the example environment file if `.env` was not created:

```bash
cp .env.example .env
php artisan key:generate
```

Review the following groups in `.env`:

```env
APP_NAME=Cirvo
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Configure Reverb when enabled:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=cirvo-app
REVERB_APP_KEY=cirvo-local-key
REVERB_APP_SECRET=cirvo-local-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

Configure Google Drive metadata integration if used:

```env
GOOGLE_DRIVE_FOLDER_ID=
GOOGLE_DRIVE_ACCESS_TOKEN=
```

Never commit real access tokens or secrets to source control.

## Development

Start the Laravel application:

```bash
php artisan serve
```

Start the Vite development server:

```bash
npm run dev
```

Start Reverb in a separate terminal:

```bash
php artisan reverb:start
```

For a combined development process:

```bash
composer dev
```

## Authentication

Cirvo uses phone numbers as the primary login and registration identifier.

- The local phone field accepts 7–14 digits
- Registration combines the selected country code with the local number
- Stored phone numbers use international format, for example `+201000000000`
- Password reset uses the current OTP flow; a production SMS or WhatsApp provider must be integrated before real OTP delivery

Admin and member routes are protected by authentication and role middleware.

## Database

Run migrations:

```bash
php artisan migrate
```

Rebuild a local database and seeders:

```bash
php artisan migrate:fresh --seed
```

Use this command only in development or on disposable databases.

## Testing and Quality

Run the complete application suite:

```bash
php artisan test
```

Run targeted tests:

```bash
php artisan test tests/Feature/Auth
php artisan test tests/Feature/Settings
```

Run all project quality checks:

```bash
composer test
```

Individual commands:

```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
npm run build
```

Use Pint to format PHP code:

```bash
vendor/bin/pint
```

## Production Build

Set production environment values, secure secrets, and configure HTTPS:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
php artisan optimize
```

Configure a process manager for:

- Laravel queue workers
- Laravel Reverb
- PHP-FPM or the selected application server
- Scheduled tasks through `php artisan schedule:run`

Example queue worker:

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=90
```

## Deployment Checklist

- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Set a valid production `APP_URL`
- Use a production database with migrations
- Configure secure session and cache stores
- Configure HTTPS and trusted proxies
- Configure mail or OTP delivery
- Configure Reverb with production credentials
- Add queue and scheduler processes
- Run storage permission checks
- Never expose `.env`, database files, or private keys
- Back up the database and uploaded/linked storage

## Project Structure

```text
app/
  Actions/       Fortify registration/password actions
  Http/          controllers and middleware
  Livewire/      application UI and workflows
  Models/        domain models
  Notifications/ application notifications
  Services/      cross-domain services
database/
  migrations/    database schema
  seeders/       development seed data
resources/
  css/           Tailwind and application styles
  js/            JavaScript and Echo setup
  views/         Blade and Livewire templates
routes/
  web.php        main application routes
  auth.php       authentication routes
  settings.php   profile and security routes
tests/
  Feature/       HTTP and Livewire feature tests
  Unit/          isolated unit tests
```

## Security

- Keep `.env` private and rotate secrets if exposed
- Use strong passwords and two-factor/passkeys where appropriate
- Apply least-privilege access to recording and Drive credentials
- Restrict file and environment permissions on servers
- Review Laravel and dependency updates regularly

## License

This project is based on Laravel and Livewire components and uses the MIT license for the framework components unless otherwise specified. Add a project-specific license file before public distribution.
