# TokAPedia

COMP6051 Web Programming final project: a Laravel e-commerce app with Admin, Member and Guest roles.

Stack: Laravel 12, PHP, MySQL (XAMPP), Bootstrap 5 + Sass + Bootstrap Icons, built with Vite.

## Requirements

- XAMPP (MySQL only; Apache is not needed)
- PHP and Composer
- Node.js and npm

## Setup

1. Start **MySQL** in the XAMPP Control Panel.
2. Open http://localhost/phpmyadmin and create an empty database named `tokapedia`.
3. In the project folder, run:

```powershell
git clone https://github.com/Vyrrls/WebProg_Group5.git
cd WebProg_Group5
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

## Run

```powershell
php artisan serve
```

Open http://127.0.0.1:8000. MySQL must be running in XAMPP.

## Demo accounts

| Role   | Username | Email                 | Password    |
|--------|----------|-----------------------|-------------|
| Admin  | `admin`  | admin@tokapedia.com   | `admin123`  |
| Member | `member` | member@tokapedia.com  | `member123` |

## Features

- **Guest:** Home, Search, Product Detail, Login, Register.
- **Member:** Cart, Checkout, Transaction Receipt, Transaction History, Profile.
- **Admin:** Manage Product (create, update, image upload), Manage Category, Profile.

## Tests

```powershell
php artisan test
```

Tests run on an in-memory SQLite database, so they don't touch your MySQL data.

## Project structure (MVC)

- `app/Models`: User, Category, Product, CartItem, Transaction, TransactionDetail
- `app/Http/Controllers`: Auth, Product, Cart, Transaction, ManageProduct, Category, Profile
- `app/Http/Middleware/EnsureRole.php`: role checks (`role:member`, `role:admin`)
- `resources/views`: Blade templates
- `resources/sass/app.scss`: Bootstrap theme (pink and blue)
- `routes/web.php`: all routes

See `Documentation.docx` for the full page-by-page documentation.
