# Laravel Feedback API

A RESTful API built with **Laravel 12** and **Sanctum** for authentication.  
This API allows users to register, login, submit feedback, add comments, and organize feedback into categories.

---

## 📌 Table of Contents

-   [Features](#features)
-   [Requirements](#requirements)
-   [Installation](#installation)

---

## 🚀 Features

-   User authentication with **Sanctum** (register, login, logout)
-   Create and list **feedback**
-   Add and view **comments** on feedback
-   Organize feedback into **categories**
-   Token-based authentication for secure API access

---

## 🛠 Requirements

-   PHP >= 8.2
-   Laravel >= 11.x
-   Composer
-   MySQL / PostgreSQL / SQLite

---

## ⚙️ Installation

Clone the repository:

```bash
git clone https://github.com/gurmandeep/laravel-product-feedback.git
cd laravel-product-feedback
```

# Install dependencies

```bash
composer install
```

# Copy environment file

```bash
cp .env.example .env
```

After copying .env.example to .env, open the .env file and update your database credentials:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

# Generate application key

```bash
php artisan key:generate
```

# Run database migrations with seeders

```bash
php artisan migrate --seed
```

# Start the development server

```bash
php artisan serve
```
