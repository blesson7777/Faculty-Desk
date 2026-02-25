# FacultyDesk

FacultyDesk is a PHP + MySQL web application for managing faculty operations such as departments, courses, subjects, timetables, diary entries, and leave requests.

## Requirements

- XAMPP (Apache + MySQL)
- PHP 8.x
- MariaDB/MySQL

## Local Setup

1. Place the project in your web root, for example: `c:\xampp\htdocs\facultydesk`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Create a database named `facultydesk`.
4. Import [`db/facultydesk (7).sql`](db/facultydesk%20(7).sql).
5. Confirm database credentials in [`connection.php`](connection.php).
6. Open `http://localhost/facultydesk/` in your browser.

## Database Note

The SQL dump is sanitized and contains schema only (no personal/sample records).  
Add your own admin/faculty seed records after import.

Example admin seed:

```sql
INSERT INTO admin (email, password) VALUES ('admin@example.com', 'admin123');
```

## Project Structure

- `index.php` - Main login page
- `admin/` - Admin dashboard and management pages
- `db/` - SQL schema/design file
- `assets/` - CSS, JS, vendor libraries, images

