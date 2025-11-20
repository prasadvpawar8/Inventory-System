# Inventory Management System (Bootstrap)

This project contains a simple Inventory Management System built with PHP, MySQL, and Bootstrap 5. It includes authentication (register/login), role-based access (admin/staff), product/supplier CRUD, order processing using a stored procedure, and low-stock notifications.

## Setup
1. Create a MySQL database (e.g. `inventory_db`).
2. Import `sql/inventory_db.sql` into your database.
3. Edit `inc/db.php` to set your DB credentials.
4. Place the `public` folder contents in your web root (or configure virtual host).
5. Visit `public/login.php` in your browser.
