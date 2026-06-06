# CSC337 Web Assignment 3

## Project Title
University Fellowship Portal

## Technology Option
Option 1: Core PHP + MySQL

## Included Requirements

- Database design with related tables
- Create, Read, Update, Delete operations
- Login and logout using PHP sessions
- Admin panel
- Home page
- About page
- Program listing page
- Application form
- Contact form
- Clean frontend layout
- Navigation menu
- Consistent design
- Search
- File upload
- Pagination
- Responsive design
- Security validation using prepared statements, CSRF token, input validation, and password hashing

## Database Tables

1. users
2. programs
3. applications
4. contact_messages

## Default Admin Login

Email: admin@example.com
Password: admin123

## Local Setup

1. Copy the project folder into your web server directory.

For XAMPP:

```text
htdocs/csc337_fellowship_portal
```

For a normal PHP server:

```text
public_html/csc337_fellowship_portal
```

2. Create/import the database.

Import this SQL file into phpMyAdmin or MySQL Workbench:

```text
database/fellowship_portal.sql
```

3. Update database credentials if required.

Edit:

```text
config/config.php
```

Default values:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'fellowship_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
```

4. Open the website in browser.

```text
http://localhost/csc337_fellowship_portal/
```

5. Open admin panel.

```text
http://localhost/csc337_fellowship_portal/login.php
```

## Deployment Notes

For LMS submission, upload the full project to any PHP and MySQL hosting service. Then import the SQL file and update database credentials in config/config.php. Submit the deployed website URL as the live project link.

## Main Files

- index.php
- about.php
- programs.php
- apply.php
- contact.php
- login.php
- logout.php
- admin/index.php
- admin/programs.php
- admin/applications.php
- admin/contacts.php
- admin/users.php
- database/fellowship_portal.sql
- assets/css/style.css
- assets/js/app.js
