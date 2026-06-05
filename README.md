# Task Management System (Laravel 12)

##  Project Overview
This is a Task Management System built using Laravel 12 with Breeze authentication, repository pattern, service layer, and role-based access control.

---

##  Features

###  Authentication
- Laravel Breeze (Blade)

###  Roles & Permissions
- Admin & User roles
- Policy-based authorization

###  Task Management
- Create Task
- Edit Task
- Delete Task
- View Task Details

###  Search & Filters
- Search by title
- Filter by status
- Filter by priority

###  Dashboard
- Total tasks
- Pending tasks
- Completed tasks
- High priority tasks

###  AI Service
- Auto-generated task summary
- AI priority tagging

###  Architecture
- Repository Pattern
- Service Layer
- Dependency Injection

---

##  Installation

```bash
git clone https://github.com/Asha-asr/task-management.git
cd task-management
composer install
npm install
npm run dev

Run migrations & seeders
    php artisan migrate --seed

Start server
    php artisan serve

Default Login
Create a user via register page.
