# Laravel Bus Booking System

A Laravel-based Bus Booking System that allows users to search buses, book tickets, manage bookings, and receive ticket confirmations via email.  
The system includes both **User** and **Admin** panels for complete management.

---

## Requirements

- XAMPP (PHP >= 8.2, MySQL)
- Composer

---

## Installation

### 1. Extract the project zip file

- Extract the zip file to your XAMPP `htdocs` directory:
  - **Windows**: `C:\xampp\htdocs\`
  - **macOS/Linux**: `/Applications/XAMPP/htdocs/` (or your XAMPP installation path)

- **Rename the extracted folder** (if needed) to your preferred project name (e.g., `bus-booking-system`)

- **Open a terminal/command prompt** and navigate to the project directory:
   ```bash
   cd C:\xampp\htdocs\bus-booking-system
   ```
   Or on macOS/Linux:
   ```bash
   cd /Applications/XAMPP/htdocs/bus-booking-system

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Start XAMPP services

- **Open XAMPP Control Panel**
- **Start Apache** (click the "Start" button)
- **Start MySQL** (click the "Start" button)

### 4. Environment setup

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Update the `.env` file with your MySQL database credentials. For XAMPP, use these default settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bus-booking-system
DB_USERNAME=root
DB_PASSWORD=
```
> **Note**: XAMPP's default MySQL username is `root` with no password. If you've set a password, update `DB_PASSWORD` accordingly.

```env
MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```
Update the following values in your .env file with valid SMTP credentials to enable the full email flow (booking confirmations, cancellations, notifications, etc.)
### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Database setup

Create a MySQL database using phpMyAdmin:

- **Open phpMyAdmin** in your browser: `http://localhost/phpmyadmin`
- **Click on "New"** in the left sidebar
- **Enter database name**: `laravel_app` (or the name you used in `.env`)
- **Click "Create"**

Alternatively, you can create the database using SQL:

- Go to the **SQL** tab in phpMyAdmin
- Run this command:
   ```sql
   CREATE DATABASE bus_booking_system;
   ```

Make sure the database name matches the `DB_DATABASE` value in your `.env` file (see step 4).

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Seed the database (recommended)

This will create roles, permissions, a super admin user, sample users.

```bash
php artisan db:seed
```

Or run migrations and seed together:

```bash
php artisan migrate:fresh --seed
```

**Note**: After seeding, you can login with the super admin account:
- **Email**: `superadmin@example.com`
- **Password**: `superAdmin@123`

The seeder creates:
- **Permissions**: `manage users`, `manage roles`, `assign roles`, `manage bookings`, `manage buses`.
- **Roles**: Super Admin (with all permissions)
- **Users**: Sample users with default `user` role.
- **Location**: Tamil Nadu district names.
## Running the Application

### Start the development server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`


## Features

- Strong Password Validation. (must include uppercase, lowercase, number, symbol)
- PDF Export functionality for bookings. (accessible to users with Manage Reports permission)
- Sample QR Code added in user ticket emails.
- Email Notifications for bookings and cancellations.
- Frontend UI refinements. (responsive layout with only Bootstrap)
- The project follows clear code separation, keeping Controllers, Services, Requests, and Models organized for maintainability and scalability.


## Planned Pending Features
- Scheduler to send weekly booking reports to all admins.
- AJAX in Controllers for dynamic updates without page reload.
- More unit and feature tests to improve application reliability.


## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
