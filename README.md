# Lab #5b: Server-Side Scripting (PHP) – CRUD Form

**Name:** Arash Adnin  
**Matric Number:** CI240106  
**Course:** Computer Science  
**Year of Study:** Year 3  

## Database Setup
1. Start **Apache** and **MySQL** in XAMPP Control Panel.
2. Create a database named `Lab_5b` and table `users`:
   ```sql
   CREATE TABLE users (
       matric VARCHAR(10) PRIMARY KEY,
       name VARCHAR(100) NOT NULL,
       password VARCHAR(255) NOT NULL,
       role VARCHAR(10) NOT NULL
   );
   ```

## Files
- `db.php` — MySQL database connection (`Lab_5b`).
- `register.php` — Registration form to insert new users into `users` with hashed passwords.
- `login.php` — Login form with session authentication and error message on invalid credentials.
- `display.php` — Session-protected page listing all users (`Matric`, `Name`, `Level`) with **Update** and **Delete** actions.
- `update.php` — Session-protected form to update a user's `Name` and `Access Level`.
- `delete.php` — Session-protected script to delete a user by `matric`.
- `logout.php` — Destroys the session and redirects to `login.php`.
- `style.css` — Styling for forms and tables.

## How to Run
1. Place this folder inside XAMPP's `htdocs` directory (`C:\xampp\htdocs\lab_5b`).
2. Open `http://localhost/lab_5b/register.php` to register users, then log in at `http://localhost/lab_5b/login.php`.
