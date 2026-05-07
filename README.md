# ICE Activity 4 - Secure PHP MySQL CRUD WebApp

This project is a small PHP/MySQL CRUD application with:

- Client-side validation with HTML and JavaScript
- Server-side validation with PHP
- MySQL CRUD operations: create, read, update, delete
- SQL injection protection using prepared statements
- XSS protection using escaped output
- Basic broken access control protection using per-record edit tokens

## Setup

1. Create the database and table by running `schema.sql` in phpMyAdmin or MySQL.
2. Update the credentials in `config.php` if your MySQL username or password is different.
3. Copy this folder into your local web server directory, for example `htdocs` if you use XAMPP.
4. Open the app in your browser, for example:

```text
http://localhost/ice-activity-4/
```

## Default Database Settings

The app expects:

- Host: `localhost`
- Database: `ice_activity4`
- Username: `root`
- Password: empty

Change these values in `config.php` if needed.

