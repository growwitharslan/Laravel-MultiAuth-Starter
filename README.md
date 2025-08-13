# Laravel 11 Multi-Authentication Starter Template

<p align="center">
  <a href="https://laravel.com" target="_blank">
    <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
  </a>
</p>

<p align="center">
  <a href="https://github.com/laravel/framework/actions">
    <img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads">
  </a>
  <a href="https://packagist.org/packages/laravel/framework">
    <img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version">
  </a>
  <a href="https://opensource.org/licenses/MIT">
    <img src="https://img.shields.io/badge/License-MIT-blue.svg" alt="License">
  </a>
</p>

## 🚀 About This Template

This is a **Laravel 11 Starter Template** that comes pre-configured with **Multi-Authentication System**. It's designed to jumpstart your Laravel projects that require separate authentication for different user types (e.g., regular users and administrators).

## ✨ Features

- **Laravel 11** - Latest Laravel framework with PHP 8.2+ support
- **Multi-Authentication** - Separate login systems for users and admins
- **Pre-configured Guards** - Web and Admin authentication guards
- **Separate Controllers** - Dedicated controllers for user and admin authentication
- **Database Migrations** - Ready-to-use database structure
- **Middleware Support** - Admin authentication middleware included
- **Modern UI Ready** - Clean structure for building beautiful interfaces
- **Security Best Practices** - Proper password hashing and validation

## 🏗️ Architecture Overview

### Authentication Structure
```
├── User Authentication (web guard)
│   ├── Login/Register
│   ├── Dashboard
│   └── User-specific routes
│
└── Admin Authentication (admin guard)
    ├── Admin Login/Register
    ├── Admin Dashboard
    └── Admin-specific routes
```

### Database Tables
- `users` - Regular user accounts
- `admins` - Administrator accounts
- `password_reset_tokens` - Password reset functionality
- `jobs` - Queue job management
- `cache` - Application caching

## 🛠️ Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL/PostgreSQL/SQLite
- Node.js & NPM (for frontend assets)

### Quick Start

1. **Clone the repository**
   ```bash
   git clone <your-repo-url>
   cd starter-multi-auth
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Start the development server**
   ```bash
   php artisan serve
   ```

8. **Build frontend assets (in another terminal)**
   ```bash
   npm run dev
   ```

## 🔐 Multi-Authentication Setup

### User Authentication
- **Routes**: `/account/login`, `/account/register`, `/account/dashboard`
- **Guard**: `web` (default Laravel guard)
- **Model**: `App\Models\User`

### Admin Authentication
- **Routes**: `/admin/login`, `/admin/register`, `/admin/dashboard`
- **Guard**: `admin`
- **Model**: `App\Models\Admin`

### Configuration Files
- `config/auth.php` - Authentication guards and providers
- `app/Http/Middleware/AdminAuthenticate.php` - Admin authentication middleware
- `app/Http/Middleware/AdminRedirect.php` - Admin redirect middleware

## 📁 Project Structure

```
starter-multi-auth/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── admin/
│   │   │   │   ├── AdminLoginController.php
│   │   │   │   └── AdminDashboardController.php
│   │   │   ├── LoginController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       ├── AdminAuthenticate.php
│   │       └── AdminRedirect.php
│   └── Models/
│       ├── Admin.php
│       └── User.php
├── config/
│   └── auth.php
├── database/
│   └── migrations/
│       ├── create_users_table.php
│       └── create_admin_table.php
├── routes/
│   └── web.php
└── resources/
    └── views/
        ├── login.blade.php
        ├── register.blade.php
        ├── dashboard.blade.php
        └── admin/
            ├── login.blade.php
            ├── register.blade.php
            └── dashboard.blade.php
```

## 🚦 Available Routes

### User Routes
- `GET /account/login` - User login page
- `POST /account/authenticate` - User authentication
- `GET /account/register` - User registration page
- `POST /account/process-register` - User registration processing
- `GET /account/dashboard` - User dashboard (authenticated)
- `GET /account/logout` - User logout

### Admin Routes
- `GET /admin/login` - Admin login page
- `POST /admin/authenticate` - Admin authentication
- `GET /admin/register` - Admin registration page
- `POST /admin/process-register` - Admin registration processing
- `GET /admin/dashboard` - Admin dashboard (authenticated)
- `GET /admin/logout` - Admin logout

## 🔧 Customization

### Adding New User Types
1. Create a new model extending `Authenticatable`
2. Add a new guard in `config/auth.php`
3. Create corresponding controllers and middleware
4. Add routes with appropriate middleware

### Modifying Authentication Logic
- Edit controllers in `app/Http/Controllers/`
- Modify middleware in `app/Http/Middleware/`
- Update authentication configuration in `config/auth.php`

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📦 Building for Production

1. **Optimize for production**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

2. **Build frontend assets**
   ```bash
   npm run build
   ```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

If you encounter any issues or have questions:

1. Check the [Laravel documentation](https://laravel.com/docs)
2. Search existing issues in the repository
3. Create a new issue with detailed information

## 🙏 Acknowledgments

- [Laravel Team](https://laravel.com) for the amazing framework
- Contributors and maintainers of this template

---

**Happy Coding! 🎉**
