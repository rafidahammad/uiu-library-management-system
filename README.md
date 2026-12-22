# LibraryHub – UIU Library Management System

A web-based library management system for United International University (UIU),
built with PHP and MySQL. Students and librarians each get their own portal to
manage books, borrowing, reservations and fines.

## Features

**Student portal**
- Sign up and log in
- Browse books by category, see new arrivals and book details
- Advanced search
- Reserve a book and join a waitlist when all copies are out
- Request books the library doesn't have
- See my borrowed books, my requests, my reservations and my fines
- Save favourites and write book reviews
- Notifications (e.g. when a reserved book becomes available)

**Librarian panel**
- Dashboard with library overview
- Add, edit and delete books, manage categories
- Manage students and members
- Issue and return books, track unreturned books
- Automatic late-return fines, mark fines as paid
- Handle reservations (waitlist moves to the next student automatically) and book requests
- Record lost and damaged books
- Reports and archive

## Tech stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Bootstrap, jQuery, DataTables, Font Awesome
- **Runs on:** localhost (XAMPP)

## How to run

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**
2. Download this repo, copy it into `C:\xampp\htdocs\` and rename the folder to `libraryhub`
3. Open `http://localhost/phpmyadmin`, create a database named **`jnv`** and **Import** `db/jnv.sql`
4. Then import `db/library_reservations.sql` into the same database (adds the waitlist feature)
5. Open `http://localhost/libraryhub` for the student portal, or `http://localhost/libraryhub/librarian` for the librarian panel

Database settings are in `librarian/dbcon.php` (default XAMPP: user `root`, no password).

## Database design

- 16 tables, including books, categories, members, borrowing, fines, reservations, reviews and notifications
- Normalized to 3NF (see `db/normalization_notes.md`)
- Views for active borrowings, book availability and the reservation queue

## Security

- Passwords are hashed with PHP's `password_hash()` (bcrypt)

## Future improvements

- Remove the fallback for older plain-text/MD5 passwords
- Switch all database queries to prepared statements

## Author

**Rafid Ahammad** – CSE, United International University
