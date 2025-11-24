# Laravel JSON Access-Based Dashboard

A **Laravel 10** project implementing a user login system with **JSON-based access control**.  
Users have access to specific sections (`Home`, `Projects`, `Users`) stored as **access IDs** in the `users` table.

The dashboard dynamically shows navbar buttons based on the user's access.

---

## Features

- User login with **username** and **password**
- JSON-based `access_ids` stored in the `users` table
- Dynamic top navbar showing buttons based on access:
    - `Home` → access ID `1`
    - `Projects` → access ID `2`
    - `Users` → access ID `3`
- Session management for logged-in users
- Section-based access control (403 Unauthorized if user lacks access)
- Seeders included for **accesses** and **users**
- Passwords are **hashed** for security

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/madushankapathi/checkAnyCar.git
cd checkAnyCar

composer install

npm install
npm run dev

cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan db:seed

php artisan serve
````

| ID | Name     |
| -- | -------- |
| 1  | home     |
| 2  | projects |
| 3  | users    |

| Username          | Password | Access IDs          |
| ----------------- | -------- | ------------------- |
| [user1@gmail.com] | user1    | [1,2,3] (all)       |
| [user2@gmail.com] | user2    | [2] (projects)      |
| [user3@gmail.com] | user3    | [1,3] (home, users) |

# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Start development server
php artisan serve

Access ID 1 → Home      → Navbar Button: Home
Access ID 2 → Projects  → Navbar Button: Projects
Access ID 3 → Users     → Navbar Button: Users

## License
The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).




