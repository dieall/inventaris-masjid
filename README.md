# Laravel 12 - Sistem Inventaris dengan Role Admin & User

Aplikasi Laravel 12 dengan sistem role admin dan user menggunakan template Mazer.

## Fitur

- ✅ Authentication system dengan login/logout
- ✅ Role-based access control (Admin & User)
- ✅ Dashboard berbeda untuk Admin dan User
- ✅ Manajemen User (Admin only)
- ✅ Template Mazer yang responsive
- ✅ Database MySQL

## Instalasi

1. Clone repository ini
2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy file environment:
   ```bash
   cp .env.example .env
   ```

4. Generate application key:
   ```bash
   php artisan key:generate
   ```

5. Konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=menpro_inventaris
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Jalankan migration dan seeder:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. Jalankan server:
   ```bash
   php artisan serve
   ```

## Login Credentials

### Admin
- Email: admin@example.com
- Password: password

### User
- Email: user@example.com
- Password: password

## Struktur Aplikasi

### Routes
- `/` - Redirect ke login
- `/login` - Halaman login
- `/dashboard` - Dashboard (berbeda untuk admin/user)
- `/users` - Manajemen user (admin only)

### Controllers
- `AuthController` - Handle authentication
- `DashboardController` - Handle dashboard
- `UserController` - Handle user management (admin only)

### Middleware
- `RoleMiddleware` - Check user role

### Views
- `layouts/master.blade.php` - Layout utama
- `layouts/auth.blade.php` - Layout untuk auth
- `auth/login.blade.php` - Halaman login
- `dashboard/admin.blade.php` - Dashboard admin
- `dashboard/user.blade.php` - Dashboard user
- `users/` - Views untuk manajemen user

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User name
- `email` - User email
- `password` - Hashed password
- `role` - User role (admin/user)
- `created_at` - Created timestamp
- `updated_at` - Updated timestamp

## Template

Menggunakan template Mazer yang responsive dan modern dengan:
- Bootstrap 5
- Font Awesome icons
- Dark/Light theme toggle
- Responsive design

## Teknologi

- Laravel 12
- PHP 8.1+
- MySQL
- Bootstrap 5
- Font Awesome
- Template Mazer