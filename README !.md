# Translation Request Management System (TRMS)

A web application for managing document translation requests within an organization. Employees submit documents for translation, managers review and approve/reject requests, translators complete approved work, and admins oversee the whole system.

Built with Laravel (PHP), MySQL, and Bootstrap.

---

## Requirements

Before running this project, make sure the following are installed:

- **Laragon** (or any local server stack with PHP 8.3+, MySQL, and Apache) — [laragon.org](https://laragon.org)
- **Composer** — [getcomposer.org](https://getcomposer.org)
- **Git** (optional, for version control)

This project was built and tested using Laragon on Windows.

---

## Setup Instructions

### 1. Install dependencies
Open a terminal inside the project folder and run:
```
composer install
```
This downloads all required PHP packages into a `vendor/` folder.

### 2. Set up the environment file
Copy `.env.example` to a new file named `.env` in the project root. Then open `.env` and set your database details:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=translation_system
DB_USERNAME=root
DB_PASSWORD=
```
Adjust the username/password if your local MySQL setup differs.

### 3. Generate an application key
```
php artisan key:generate
```

### 4. Create the database
In phpMyAdmin or HeidiSQL, create a new empty database named `translation_system` (or whatever name you used in `.env`).

### 5. Run the migrations
```
php artisan migrate
```
This builds all the required tables automatically.

### 6. Link storage
```
php artisan storage:link
```
This allows uploaded files to be accessed securely through the app.

### 7. Start the server
If using Laragon, click **Start All**, then visit the project's auto-generated URL (e.g. `http://translation-system.test`).

If not using Laragon, you can instead run:
```
php artisan serve
```
and visit `http://localhost:8000`.

---

## Logging In

Visit `/login` to sign in. Each employee's role (Requester, Manager, Translator, or Admin) determines which dashboard they see after logging in — this is assigned automatically based on their account, not selected at login.

**Test accounts** (see the separate Test Account Credentials document, or ask the development team):

| Role | Employee ID | Password |
|---|---|---|
| Requester | EMP1001 | password123 |
| Manager | EMP2001 | password123 |
| Translator | EMP3001 | password123 |
| Admin | EMP4001 | password123 |

---

## Features

- **Requester**: submit a document for translation (PDF/DOCX, max 20MB), track status of submitted requests
- **Manager**: review pending requests, approve or reject (rejection requires a reason)
- **Translator**: view approved requests, upload the completed translation
- **Admin**: view all requests system-wide, manage employee accounts, view a full activity log, see summary statistics
- **Bilingual interface**: switch between English and Arabic from any page
- **Email notifications**: automatic notification sent whenever a request's status changes
- **Security**: uploaded files are encrypted at rest and only accessible to authorized users

---

## Notes for Reviewers

- All file uploads are encrypted before being stored, and decrypted on download through a permission-checked route — files cannot be accessed by browsing to a raw URL.
- Every request action (submit, approve, reject, resolve) is recorded in the Activity Log, visible on the Admin dashboard.
- If anything doesn't load correctly, check that `php artisan migrate` completed successfully and that the `.env` database credentials match your local setup.

---

## Contact

For questions about this project, reach out to:

**Shog Al-Enazi**
salenazi@psmchs.edu.sa || shog.cs@outlook.com

**Aryam Alzahrani**
aaalzahrani@psmchs.edu.sa
