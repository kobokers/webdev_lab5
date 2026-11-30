# BIC21203 Web Development: Lab 5

Server-side scripting with PHP and MySQL/MyPHPAdmin.
Student: Akmal Syazwan bin Abd. Halim (CI250116), Section 3

## Contents

```
lab_5a/
  lab5a_q1.php            Personal details in an HTML table (variables, echo)
  lab5a_q2.php            Associative array displayed with foreach
  lab5a_q3.php            calculateArea() function with two parameters
lab_5b/
  create_table.sql        Creates the Lab_5b database and users table
  insert_users.sql        Sample users (optional)
  db.php                  Database connection
  register.php            Registration form
  register_process.php    Inserts a new user (password hashed)
  login.php               Login form
  login_process.php       Checks credentials, starts the session
  users.php               User list with Update and Delete links
  update.php              Edit a user
  delete.php              Delete a user
  auth.php                Session check, included by protected pages
  logout.php              Ends the session
```

## Requirements

- XAMPP (Apache, PHP 8 or later, MySQL/MyPHPAdmin)
- Browser

## Setup

1. Copy `lab_5a` and `lab_5b` into the XAMPP `htdocs` folder.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin, go to the SQL tab and run `lab_5b/create_table.sql`. This creates the `Lab_5b` database and the `users` table.
4. Optional: with `Lab_5b` selected, run `lab_5b/insert_users.sql` to add sample users.
5. Check `lab_5b/db.php`. The defaults are user `root` with an empty password, which matches XAMPP. Change them if the MySQL login is different.

## Database

```sql
CREATE TABLE users (
  matric VARCHAR(10) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(10) NOT NULL
);
```

## Sample accounts (insert_users.sql)

| Matric | Name | Role | Password |
| --- | --- | --- | --- |
| 02000 | Nur Ariffin Mohd Zin | lecturer | pass02000 |
| A100 | Ahmad | student | passA100 |
| A101 | Abu | student | passA101 |
| A103 | Ahmad bin Abu | student | passA103 |
