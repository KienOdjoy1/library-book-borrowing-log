# Library Book Borrowing Log

## About the Project

The Library Book Borrowing Log is a web-based library management system developed using Laravel and PostgreSQL. It helps manage library book records and monitor borrowing and returning transactions.

## Group Members

1. Lester Terante
2. Kent Tabaranza
3. Kien Shardy Odjoy
4. Lance Inojales

## Features

- Add, view, edit, and delete books.
- Record book borrowing transactions.
- Record returned books.
- Track Borrowed, Overdue, and Returned statuses.
- Automatically update available book copies.
- Prevent duplicate ISBN entries.
- Prevent borrowing when no copies are available.
- Hide unavailable books from the book selection dropdown.
- Validate required fields.

## Technologies Used

- Laravel
- PHP
- PostgreSQL
- Blade
- HTML
- CSS

## Prerequisites

Before installing the project, make sure you have:

- PHP
- Composer
- PostgreSQL
- Git
- A web browser

The PHP PostgreSQL extensions (`pdo_pgsql` and `pgsql`) must also be enabled.

## Installation and Setup

1. Clone or download the repository.
2. Open the project folder in the terminal.
3. Install dependencies:

```bash
composer install
```

4. Create the environment file:

```bash
copy .env.example .env
```

5. Create a PostgreSQL database named:

```text
library_log
```

6. Configure your database connection in the `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Replace the username and password with your own PostgreSQL credentials.

7. Generate the application key:

```bash
php artisan key:generate
```

8. Run database migrations:

```bash
php artisan migrate
```

9. Start the Laravel development server:

```bash
php artisan serve
```

10. Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Screenshots

### 1. Books Page

![Books Page](screenshots/books.png)

### 2. Add New Book

![Add New Book](screenshots/addbook.png)

### 3. Borrowing Page and Borrowing Records

![Borrowing Log](screenshots/borrow.png)

### 4. View Book and Borrowing History

![View Book](screenshots/viewbook.png)

## Live Demonstration

The project demonstration includes:

- Books CRUD operations.
- Borrowing a book.
- Returning a book.
- Required field validation.
- Duplicate ISBN validation.
- Borrowing log and status monitoring.
- Available copies management.

## Project Purpose

This project was developed as an IT-110 Final Project for educational purposes.