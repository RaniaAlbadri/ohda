# Ohda | عُهدة

A community equipment-lending platform built with Laravel, MySQL, and Tailwind CSS.

Ohda helps community members share tools and equipment, request borrowing periods, and track approvals, handovers, returns, and reviews.

The application includes an Arabic right-to-left interface and separate member and administrator capabilities.

## Features

### Members

- Register, log in, and manage a profile.
- Request a password-reset email and set a new password using the reset link (requires mail configuration).
- Create and edit equipment listings.
- Upload and replace equipment cover images.
- Search listings by name or description and filter by category.
- Pause, archive, and republish owned listings.
- Request equipment for a specific date range.
- Approve or reject incoming borrowing requests.
- Cancel eligible requests before handover.
- Record physical handover and return, including condition notes.
- Review completed borrowing experiences.
- Track request history and in-app notifications.
- Delete individual notifications or all notifications belonging to the signed-in account.
- Dismiss rejected, expired, completed, and cancelled requests from the owner's incoming list, individually or in bulk, while preserving the borrower's view and request history.
- View a personal dashboard with borrowing statistics.

### Administrators

- View platform statistics.
- Search categories by name and manage them in a paginated table.
- Create, edit, activate, and deactivate categories.
- Delete unused categories individually or in bulk across all pages; categories linked to equipment remain protected.
- Hide and restore equipment listings.
- Suspend and reactivate member accounts.
- Record reasons for moderation actions.
- View recent administrative actions.
- Manage equipment and members through tables with status indicators and reason fields.

## Database Documentation

- [Database relationships and constraints](docs/database-erd.md)
- [SQL reporting queries](docs/report-queries.sql)

The reports cover actual borrowing frequency, overdue requests,
request-status distribution, and equipment ratings.

## Screenshots

### Equipment Catalog
![Equipment catalog](docs/screenshots/equipment.png)

### Equipment Details
![Equipment details](docs/screenshots/equipment-details.png)

### Member Dashboard
![Member dashboard](docs/screenshots/dashboard.png)

### Administration Dashboard
![Administration dashboard](docs/screenshots/admin-dashboard.png)

## Borrowing Rules

- Members cannot borrow their own equipment.
- Borrowing dates include both the start and return days.
- Requests must respect the equipment's maximum borrowing duration.
- Pending requests do not reserve equipment.
- Approval reserves the requested period.
- Overlapping pending requests are rejected when another request is approved.
- Active borrowings cannot be cancelled.
- Equipment cannot be handed over while another borrowing is still active.
- Reviews are limited to one per completed borrowing request.
- Pending requests expire after their start date has passed.
- Accounts with pending, approved, or active requests cannot be suspended through the administration screen.

## Technology Stack

- PHP 8.2+
- Laravel 12
- Laravel Breeze authentication scaffolding
- Blade templates
- Tailwind CSS
- Alpine.js
- MySQL-compatible database
- Vite and npm
- PHPUnit
- SQLite in-memory database for automated tests

## Local Installation

### 1. Clone the repository

```bash
git clone https://github.com/RaniaAlbadri/ohda.git
cd ohda
```

### 2. Install dependencies

```bash
composer install
npm ci
```

### 3. Create the environment file

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

On macOS or Linux:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

Create an empty database named `ohda`:

```sql
CREATE DATABASE ohda
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Update the following values in `.env`:

```env
APP_NAME=Ohda
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ohda
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Use your own local database credentials.

### 5. Create tables and seed categories

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed --class=CategorySeeder
```

The category seeder creates initial categories. It does not create shared administrator credentials.

### 6. Prepare storage and frontend assets

```bash
php artisan storage:link
npm run build
```

### 7. Start the application

```bash
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

Register an account to use the member features.

For frontend development, run `npm run dev` in a separate terminal instead of rebuilding assets after each change.

## Email and Password Reset

Password reset uses Laravel's existing authentication flow. Configure SMTP to deliver reset links to real inboxes. The sender address is separate from the registered member address requesting a reset.

For local development with Gmail, enable two-step verification on the sender account and create an app password at [Google App Passwords](https://myaccount.google.com/apppasswords). Account policies may restrict availability; see [Google's app-password guidance](https://support.google.com/accounts/answer/185833).

Set these values in your local `.env`, replacing the placeholders:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-sender@gmail.com
MAIL_PASSWORD="your-app-password-without-spaces"
MAIL_FROM_ADDRESS="your-sender@gmail.com"
MAIL_FROM_NAME="Ohda"
```

Use the app password, not the Google account password. Remove an old `MAIL_URL` override if one is configured. Keep these credentials in `.env`; never copy them into the README or commit them.

After changing mail settings:

```bash
php artisan config:clear
```

Set `APP_URL` to the address used to open the application. For `php artisan serve`, the default is `http://127.0.0.1:8000`. A localhost reset link must be opened on the same computer while the application is running; deployment requires a publicly reachable application URL.

To check delivery:

1. Use an account registered in Ohda with an inbox you can access.
2. Sign out and select the password-reset option on the login page.
3. Submit that account's email address and check the inbox and spam folder.
4. Open the reset link, set a new password, and verify that you can log in.

If the email address is not registered, the application cannot reset that account. Repeated requests may be temporarily throttled. Automated authentication tests do not prove that Gmail delivered an actual message; check delivery separately.

This setup sends authentication emails. It does not add Google sign-in or email delivery for borrowing notifications.

## Administrator Setup

Register a local account through the application first.

Open Tinker:

```bash
php artisan tinker
```

Replace the example email with the account you registered:

```php
$user = \App\Models\User::where('email', 'your-email@example.com')->firstOrFail();
$user->role = 'admin';
$user->save();
exit
```

Open `/admin` while signed in with that account.

Administrator roles are not selectable during public registration.

## Scheduled Tasks

The application checks for expired pending requests every minute.

For local development, keep this command running in a separate terminal:

```bash
php artisan schedule:work
```

To run expiration processing manually:

```bash
php artisan borrow-requests:expire
```

The local scheduler stops when its terminal closes. A deployed application requires server-side scheduler configuration.

The application uses the `Asia/Baghdad` timezone.

## Tests

Ensure the PHP `pdo_sqlite` extension is enabled.

```bash
php artisan config:clear
php artisan test
```

The test configuration uses an in-memory SQLite database rather than the application's MySQL database.

Run the suite locally to obtain the current test and assertion counts.

Coverage includes:

- Authentication and profile flows.
- Administrator access restrictions.
- Equipment ownership permissions.
- Prevention of borrowing one's own equipment.
- Rejection of overlapping pending requests after approval.
- Prevention of cancellation after handover.
- Review eligibility and duplicate prevention.
- Suspended-account access restrictions.
- Administrative account-status audit records.
- Notification deletion and account isolation.
- Individual and bulk incoming-request dismissal with history preservation.
- Category search and pagination, individual and bulk deletion, linked-equipment protection, and administrator-only access.

These tests do not verify simultaneous requests against MySQL. Database concurrency testing remains a separate validation task.

## Project Structure

```text
app/Console/Commands   Scheduled expiration command
app/Http/Controllers  Member and administrator request handling
app/Http/Middleware   Account-status enforcement
app/Http/Requests     Input validation
app/Models            Database models and relationships
app/Notifications     In-app database notifications
app/Observers         Request history and notification handling
app/Policies          Resource authorization
database/migrations   Database schema
database/seeders      Initial categories
resources/views       Blade pages and components
routes                Web routes and scheduled tasks
tests                 Automated tests
```

## Current Scope

- One community.
- Free equipment lending.
- Each listing represents one physical item.
- Incoming-request cleanup hides eligible requests from the owner's inbox; it does not delete borrowing records.
- Bulk category deletion applies to all unused categories, including those outside the current search results.
- One cover image can be uploaded or replaced through the current forms.
- Borrowing notifications are stored inside the application.
- Authentication emails require a configured mail transport.
- Notification counts refresh on page navigation or reload.
- Automated reminder emails and real-time notification delivery are not implemented.

## Data and Deployment Notes

- Keep `.env` and credentials out of version control.
- Uploaded images and database records require separate backups.
- GitHub hosts the source code; it does not run the Laravel application.
- Production deployment requires additional hosting and environment configuration.
