


---------------------------------------------------------------Customer Management System-------------------------------------------------

-----------Project Overview

A simple PHP & MySQL-based admin panel for managing customer data with features like, 
1.Admin login
2.Forgot Password
3.Password Reset
4.Customer management
5.Column sorting on header click
6.Search (global or per column) — Name,City
7.Pagination: 10, 20, 50, 100 rows per page
8.Add a checkbox for each row + a button:
9.When clicked: open selected record in a new tab for editing and save changes and refresh the DataTable.
10.Add "Add New" button to insert a new customer and then refresh the table.

It’s designed for local development on WAMP/XAMPP but can be deployed on a live server.


-------------------Features

Admin Login (Bcrypt passwords)

Add Customer form 

View Customers with:

Pagination

Search (global & per column)

Column sorting

Copy Customer Data to Customer2 via API

Forgot Password flow

Session-based authentication

Responsive front-end

--------------------Tech Stack

Backend: PHP 8+

Database: MySQL 

Frontend: HTML, CSS, Bootstrap 5, jQuery

AJAX: For Copy Customer API

--------------------------------------Installation---------------------------------

1.Add project to your web server (e.g., C:/wamp64/www/Customer)

2.Create database in phpMyAdmin:CREATE DATABASE u670329957_cloudbizerpv6;

3.Import SQL tables from database.sql

4.Configure database connection in db.php:

<?php
$servername = "localhost";//change 
$username = "root";//change
$password = "";//change
$dbname = "u670329957_cloudbizerpv6";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

5.Open in browser:http://localhost/Customer/index.php


----------------------------Usage----------------------------------------------------

Admin Login: index.php
Login username:admin
login password:admin
Forgot Password: forgot_password.php → Reset password
Forgot password email :reshmatr15@gmail.com

View & Manage Customers: customer_data.php
Search, sort, pagination,Edit

Copy Customer Data: Click "Copy Data" button

Add Customer: add_customer.php
-----------------API Endpoints

Copy Customer Data: copy_api.php

Method: GET

Returns: JSON {status: "success|error", message: "..."}

--------------------------------Note---------------------------------------------
1.Forgot password uses token & expiry (or simple reset locally)
Change it with Email notifications using PHPMailer.

2.change database admin_users table email field with a another.






