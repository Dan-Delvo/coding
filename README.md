# Laravel Task App

This is a Laravel 13 project with Vite/Tailwind frontend assets.

## Requirements

- PHP `8.3+`
- Composer `2+`
- Node.js `20+` and npm
- MySQL `8+` (or compatible MariaDB)

## 1) Clone Project

```bash
git clone https://github.com/Dan-Delvo/coding.git coding
cd coding
```

## 2) Create Database

Create a MySQL database (example: `coding`):

```sql
CREATE DATABASE coding;
```

## 3) Environment Setup

Copy `.env.example` to `.env` and set your DB credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coding
DB_USERNAME=root
DB_PASSWORD=
```

## 4) Install + Build + Migrate (Copy-Paste)

Run this from the project root:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
```

For Windows PowerShell, use this instead of `cp`:

```powershell
Copy-Item .env.example .env
```

Windows PowerShell quick start:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate
npm install
npm run build
```

## 5) Run in Development

Run backend + queue worker + Vite together:

```bash
composer run dev
```

App URL: `http://127.0.0.1:8000`

## Useful Commands

Run tests:

```bash
php artisan test
```

Code formatting (Laravel Pint):

```bash
vendor/bin/pint
```
