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

## Setup

1. Create the database and table:
   ```sql
   CREATE DATABASE contact_db;
   -- then run database.sql against it
   ```
2. Copy the example DB config and fill in your real credentials:
   ```
   cp includes/db.example.php includes/db.php
   ```
   `includes/db.php` is gitignored, so your credentials stay local.
3. Serve the project with a local PHP server:
   ```
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000/index.php`.

## Project structure

```
index.php          home page — lists all contacts
pages/
  add.php           add-contact form
  edit.php           edit-contact form
includes/
  api.php             handles add / edit / delete requests, returns JSON
  db.php              database connection (gitignored)
  db.example.php      template for db.php
css/
  style.css
js/
  app.js            fetch logic for all three forms
database.sql        table schema
```

## Notes

- Contact IDs are not resequenced after deletes — gaps are expected
  (auto-increment behavior), not a bug.
- This is a learning project. For production use you'd also want
  authentication, CSRF protection, and rate limiting on the API endpoint.
