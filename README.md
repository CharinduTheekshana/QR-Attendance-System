<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:


## Attendance QR App

Laravel 12 application that records student attendance with QR codes. The system supports three roles:

- **Admin** – manage student profiles (auto-creates login accounts using NIC as the first password).
- **Lecturer** – create lectures and generate signed QR codes for each session.
- **Student** – scan QR codes from the browser to mark attendance within the allowed time window.

The project uses [Laravel Breeze](https://laravel.com/docs/starter-kits#laravel-breeze) (Blade) for authentication scaffolding and [simple-qrcode](https://github.com/SimpleSoftwareIO/simple-qrcode) for QR generation. QR scanning is handled via [html5-qrcode](https://github.com/mebjas/html5-qrcode) loaded from a CDN.

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+
- MySQL (or MariaDB) running locally

## Environment Setup

1. Copy `.env.example` to `.env`.
2. Update the database section (already preset) with your MySQL credentials:
	```env
	DB_CONNECTION=mysql
	DB_DATABASE=assignment
	DB_USERNAME=root
	DB_PASSWORD=
	QR_SIGNATURE_EXPIRE_MINUTES=15
	```
3. Generate the application key:
	```bash
	php artisan key:generate
	```

## Installation Commands

```bash
composer install
npm install
php artisan migrate --seed
npm run build
```

> The seed step creates an admin account `admin@example.com` and a lecturer account `lecturer@example.com`. Both default to the password `password`; update them after logging in.

## Usage Workflow

1. **Admin**
	- Log in with the seeded admin credentials.
	- Open the *Students* menu to add students.
	- Each student gains a linked user account (password = their NIC). Share credentials securely.
2. **Lecturer**
	- Sign in with the seeded lecturer account or an account the admin created manually.
	- Create a lecture, then open the QR page to display or download the signed QR code.
3. **Student**
	- Log in with the provided email/NIC password.
	- Open the *Scan QR* page, allow camera access, and scan the lecture QR during the allowed time window (lecture duration + 15 minute grace period).
	- Duplicate scans for the same lecture are ignored with a helpful message.

## Running the App

```bash
php artisan serve
```

Visit `http://localhost:8000`. For asset hot-reloading during development, run `npm run dev` in a separate terminal.

## Testing

```bash
php artisan test
```

## Key Directories

- `app/Http/Controllers` – feature controllers for students, lectures, and attendance.
- `resources/views` – Blade templates for CRUD screens, QR display, and the scan page.
- `database/migrations` – schema definitions for users, students, lectures, and attendances.
- `database/seeders` – `AdminUserSeeder` and `LecturerSeeder` seed default staff accounts.
- `resources/views/lecturers` – admin-facing screens to manage lecturer accounts.

## Create Additional Lecturers

Run `php artisan tinker` and execute the snippet below to promote or create a lecturer without touching raw SQL:

```php
$user = \App\Models\User::firstOrCreate(
	['email' => 'newlecturer@example.com'],
	['name' => 'Another Lecturer', 'password' => bcrypt('secret')]
);
$user->forceFill(['role' => \App\Models\User::ROLE_LECTURER])->save();
```

Alternatively, duplicate `LecturerSeeder` with the desired credentials and call it from `DatabaseSeeder` for repeatable seeding.

## Next Steps (Optional Enhancements)

- Add lecturer management to the admin area.
- Provide lecture-level attendance summaries for lecturers.
- Send email notifications after successful scans.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
