# School Student Record Management System

A web application built with **Laravel 13** to maintain student records of a school. Admin can add, view, update and delete students, search and filter the list, and keep deleted records in a trash for restoring later.

## Features

- Admin login and logout (all pages are protected)
- Dashboard with total students, status-wise count and class-wise count
- Add, view, update and delete students
- Unique admission number and required field validation
- Search by name, filter by class, section and status
- Column sorting (admission number, name, class, status)
- Pagination
- Soft delete with Trash and Restore
- Student photo upload (jpg/png, max 1 MB)
- Export student list to CSV (respects search and filters)
- Print student details

## Student Fields

Admission number, name, class, section, date of birth, guardian name, guardian contact, status (Active, Inactive, Transferred, Passed Out) and photo.

## Tech Stack

- PHP 8.3+, Laravel 13
- MySQL
- Blade templates, Bootstrap 5

## Setup

1. Clone the project and open the folder

```bash
git clone https://github.com/manish127899/student-management_laravel_project.git
cd student-management_laravel_project
```

2. Install packages

```bash
composer install
```

3. Create the env file and app key

```bash
copy .env.example .env
php artisan key:generate
```

4. Create an empty MySQL database named `student_management`, then set these values in `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

5. Create tables and demo data

```bash
php artisan migrate --seed
php artisan storage:link
```

6. Start the server

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in the browser.

## Demo Login

- Email: `admin@school.com`
- Password: `Manish@2007`

(Demo credentials created by the seeder. Change the password before using the project for real data.)

## Developed By

Manish Kumar