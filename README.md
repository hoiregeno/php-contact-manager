# Contact Directory

A small PHP + MySQL + JavaScript CRUD app, built as practice for sending
and handling JSON between the browser and a PHP backend (`json_encode` /
`fetch`).

## Features

- **Add** a contact (name, email) with server-side validation
- **Edit** an existing contact
- **Delete** a contact, with a confirmation prompt
- Duplicate-email protection via a `UNIQUE` constraint
- JSON responses from PHP, read and handled by `fetch()` in the browser

## Tech stack

- PHP (`mysqli`, prepared statements)
- MySQL
- Vanilla JavaScript (`fetch`, `FormData`, `async/await`)
- Plain CSS (no framework)

## Setup (XAMPP)

1. Clone this repo into your `htdocs` folder:
   ```
   C:\xampp\htdocs\contact-directory   (Windows)
   /Applications/XAMPP/htdocs/contact-directory   (macOS)
   ```
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create a database
   named `contact_db`, and run `database.sql` against it to create the table.
4. In `includes/db.php`, set your credentials (XAMPP's MySQL default is
   username `root` with no password, unless you've changed it):
   ```php
   $hostname = "localhost";
   $username = "root";
   $password = "";
   $dbname = "contact_db";
   ```
5. Visit `http://localhost/contact-directory/index.php`.

## Project structure

```
index.php          home page — lists all contacts
pages/
  add.php           add-contact form
  edit.php          edit-contact form
includes/
  api.php           handles add / edit / delete requests, returns JSON
  db.php            database connection (gitignored — not committed)
css/
  style.css
js/
  app.js            fetch logic for all three forms
database.sql        table schema
```

## Notes

- `includes/db.php` is gitignored since it holds database credentials.
  If you're cloning this repo, you'll need to create it yourself using
  the snippet in step 4 above.
- Contact IDs are not resequenced after deletes — gaps are expected
  (auto-increment behavior), not a bug.
- This is a learning project. For production use you'd also want
  authentication, CSRF protection, and rate limiting on the API endpoint.
