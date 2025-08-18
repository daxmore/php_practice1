# Roadmap: Basic PHP CRUD & Auth

This roadmap outlines the steps to build a simple yet complete Create, Read, Update, Delete (CRUD) and user authentication system using PHP and MySQL.

## Step 1: Environment & Database Setup
- **Goal:** Prepare the database and a configuration file for the application.
- **Actions:**
    1. Create a MySQL database named `gemini_crud_auth`.
    2. Create a `config.php` file to store database credentials (`localhost`, `root`, ``, `gemini_crud_auth`) and establish a connection to the database.
    3. Create a `users` table for storing user credentials (id, username, password, created_at).
    4. Create a `products` table (or any other resource, e.g., `posts`) for the CRUD operations (id, name, description, price, created_at).

## Step 2: Create (C)
- **Goal:** Allow users to add new records to the database.
- **Actions:**
    1. Create an `create.php` file with an HTML form to input data for a new product.
    2. The form should submit to itself or another PHP script.
    3. The PHP script will process the form data, validate it, and use a prepared `INSERT` statement to save it to the `products` table.
    4. Redirect the user to the main list page after successful creation.

## Step 3: Read (R)
- **Goal:** Display all records from the database.
- **Actions:**
    1. Create an `index.php` file.
    2. This file will fetch all records from the `products` table using a `SELECT` query.
    3. Display the data in an HTML table.
    4. Each row should have "Edit" and "Delete" links.

## Step 4: Update (U)
- **Goal:** Allow users to edit existing records.
- **Actions:**
    1. Create an `update.php` file.
    2. This page will take a record `id` from the URL (e.g., `update.php?id=5`).
    3. Fetch the existing data for that record and pre-fill an HTML form with it.
    4. When the form is submitted, the PHP script will use a prepared `UPDATE` statement to save the changes.
    5. Redirect the user back to the main list page (`index.php`).

## Step 5: Delete (D)
- **Goal:** Allow users to remove records from the database.
- **Actions:**
    1. Create a `delete.php` file.
    2. This script will take a record `id` from the URL.
    3. It should ask for confirmation before proceeding (e.g., using a simple JavaScript `confirm()` dialog).
    4. Use a prepared `DELETE` statement to remove the record from the `products` table.
    5. Redirect the user back to the `index.php` page.

## Step 6: User Authentication
- **Goal:** Implement user registration, login, and logout functionality.
- **Actions:**
    1. **Registration:**
        - Create `register.php` with a form for username and password.
        - On submission, hash the password using `password_hash()`.
        - Store the username and the *hashed* password in the `users` table.
    2. **Login:**
        - Create `login.php` with a form for username and password.
        - On submission, retrieve the user from the `users` table by their username.
        - Use `password_verify()` to compare the submitted password with the stored hash.
        - If successful, start a session using `session_start()` and store a value to indicate the user is logged in (e.g., `$_SESSION['loggedin'] = true;`).
    3. **Logout:**
        - Create `logout.php`.
        - This script will destroy the current session and redirect the user to the login page.

## Step 7: Page Protection (Authorization)
- **Goal:** Restrict access to the CRUD pages so only logged-in users can view them.
- **Actions:**
    1. At the very top of `index.php`, `create.php`, `update.php`, and `delete.php`, add a PHP block.
    2. This block will start the session and check if the `$_SESSION['loggedin']` variable is set and true.
    3. If the user is not logged in, redirect them to `login.php`.
