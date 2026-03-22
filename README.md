# 🍔 SmartFood – Online Food Ordering System
### University Project | Laravel Full-Stack Application

---

## 📋 TABLE OF CONTENTS
1. [Project Overview](#project-overview)
2. [Tech Stack](#tech-stack)
3. [Setup Guide (XAMPP)](#setup-guide)
4. [Database Design](#database-design)
5. [Project Structure](#project-structure)
6. [Features](#features)
7. [Seeder & Dummy Data](#seeder)
8. [Admin Credentials](#credentials)
9. [Viva Notes](#viva-notes)

---

## Project Overview
SmartFood is a modern online food ordering web application built with Laravel (MVC). 
It allows customers to browse menus, add items to cart, and place orders — 
while admins can manage foods, categories, and orders from a dedicated panel.

---

## Tech Stack
- **Frontend**: HTML5, CSS3, Vanilla JavaScript (no jQuery dependency)
- **Backend**: PHP Laravel 10.x
- **Database**: MySQL 8.x
- **Architecture**: MVC (Model-View-Controller)
- **Auth**: Laravel Breeze (custom extended)
- **Server**: XAMPP (Apache + MySQL)

---

## Setup Guide (XAMPP)

### Step 1: Prerequisites
```
- XAMPP with PHP 8.1+ and MySQL
- Composer (https://getcomposer.org)
- Node.js 16+ (for npm assets)
```

### Step 2: Install Laravel & Dependencies
```bash
# Navigate to htdocs
cd C:/xampp/htdocs

# Create Laravel project
composer create-project laravel/laravel smartfood

# Enter project folder
cd smartfood

# Install npm dependencies
npm install
```

### Step 3: Configure Environment
```bash
# Copy env file
cp .env.example .env

# Generate app key
php artisan key:generate
```

Edit `.env` file:
```env
APP_NAME=SmartFood
APP_URL=http://localhost/smartfood/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartfood_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Create Database
```sql
-- In phpMyAdmin or MySQL CLI:
CREATE DATABASE smartfood_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 5: Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### Step 6: Storage Link (for food images)
```bash
php artisan storage:link
```

### Step 7: Start Development Server
```bash
php artisan serve
# Visit: http://127.0.0.1:8000
```

---

## Database Design

### Tables & Relationships

```
users           — Customer accounts
admins          — Separate admin accounts
categories      — Food categories (e.g., Burger, Pizza)
foods           — Food items (belongs to category)
orders          — Customer orders (belongs to user)
order_items     — Line items in an order (belongs to order & food)
payments        — Payment records (belongs to order)
```

### ER Diagram (Text)
```
users ──────────< orders >──────────< order_items >────────── foods
                               |                                  |
                          payments                           categories
admins (separate table, no FK to users)
```

---

## Admin Credentials (After Seeding)
```
Email:    admin@smartfood.com
Password: admin123
```

## Test User Credentials
```
Email:    user@smartfood.com  
Password: user1234
```

---

## Viva Notes

### MVC Explained in this Project:
- **Model**: `app/Models/` — Eloquent ORM, relationships, business logic
- **View**: `resources/views/` — Blade templates, layouts, components
- **Controller**: `app/Http/Controllers/` — Request handling, response

### Key Laravel Concepts Used:
1. **Eloquent ORM** — `hasMany`, `belongsTo`, `hasManyThrough`
2. **Middleware** — Auth guard, admin guard
3. **Form Requests** — Validation classes in `app/Http/Requests/`
4. **Resource Controllers** — RESTful CRUD via `Route::resource()`
5. **Blade Directives** — `@auth`, `@foreach`, `@include`, `@extends`
6. **Session** — Cart stored in session
7. **Migrations** — Database schema version control
8. **Seeders** — Dummy data for testing
9. **File Storage** — `Storage::disk('public')` for food images
10. **AJAX** — Cart operations without page reload
