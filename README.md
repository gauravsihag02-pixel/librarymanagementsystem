# Library Management System

A PHP & MySQL (XAMPP) based Library Management System with a dashboard UI, book/member management, transactional issue/return workflows, stock control, and overdue fine calculation.

## Tech Stack
- Backend: PHP (MySQLi)
- Database: MySQL / MariaDB
- Frontend: HTML5, CSS3 (Flex/Grid)
- Local Server: XAMPP

## Project Structure
- `index.php` — Dashboard with summary cards and pending returns table
- `books.php` — Add, search, list, and safely delete books
- `members.php` — Register and view members
- `issue.php` — Transactional book issue (14-day due date, stock decrement)
- `return.php` — Transactional return, fine calculation, and stock restore
- `db.php` — Local database connection (ignored if using `db.example.php`)
- `db.example.php` — Sample database configuration template
- `style.css` — Dashboard stylesheet
- `database.sql` — Database schema and tables

## Setup Steps
1. Clone the repository into `C:\xampp\htdocs\library_system`.
2. Copy `db.example.php` to `db.php` and update `$host` (port `3306` or `3307`), `$user`, `$pass`, and `$dbname`.
3. Start **Apache** and **MySQL** in XAMPP Control Panel.
4. Import `database.sql` via phpMyAdmin or MySQL CLI.
5. Open `http://localhost/library_system/index.php` in your browser.
6.