#  CoWorking Space Management System

A Laravel-based web application to manage coworking spaces — including workspace listings, bookings, admin panel, and user authentication.

##  Tech Stack
- **Backend:** PHP (Laravel Framework)
- **Database:** MySQL
- **Frontend:** Blade Templates, Bootstrap/CSS
- **Other:** Laravel Auth, Middleware, MVC Architecture

##  Features
- User registration and login
- Book available workspaces
- Admin panel to manage bookings and users
- View booking history


## Installation

```bash
git clone https://github.com/Arsh-Shaikh11/coworking-space-laravel.git
cd coworking-space-laravel
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
