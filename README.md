# Student CRUD – README

## Project Overview

This is a simple Student Management System built with **PHP** and **MySQL**, styled using **Bootstrap 5**. It allows users to **Create**, **Read**, **Update**, and **Delete** student records through a web interface.

---

## Project Files

| File | Role |
|---|---|
| `config.php` | Connects PHP to the MySQL database |
| `index.php` | Homepage — displays all student records in a table |
| `add.php` | Page with the form to add a new student |
| `edit.php` | Page with the form to edit an existing student |
| `insert.php` | Receives add form data and saves it to the database |
| `update.php` | Receives edit form data and updates the database |
| `delete.php` | Deletes a student record from the database |

---

## How to Run the Project

1. Install **XAMPP** or **WAMP** on your computer.
2. Place the `student_crud` folder inside the `htdocs` directory (XAMPP) or `www` directory (WAMP).
3. Start **Apache** and **MySQL** from the XAMPP/WAMP control panel.
4. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
5. Create a new database named `crud_db`.
6. Run the following SQL to create the students table:

```sql
CREATE TABLE students (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    email  VARCHAR(100) NOT NULL
);
```

7. Visit `http://localhost/student_crud/index.php` in your browser.

---

## Guide Question 1: How does the form send data to PHP?

When a user fills out the student form and clicks **Submit**, the browser collects all input field values and sends them to a PHP file for processing. This is done using the HTML `<form>` element with two key attributes:

- **`method="POST"`** — tells the browser to send the data in the request body (hidden from the URL). This is the standard method for form submissions that create or modify data.
- **`action="insert.php"`** — tells the browser which PHP file should receive and process the submitted data.

### Example from `add.php`:

```html
<form method="POST" action="insert.php">
    <input type="text"  name="name"   placeholder="Enter student name" required>
    <input type="text"  name="course" placeholder="e.g. BSIT, BSCS"   required>
    <input type="email" name="email"  placeholder="Enter email address" required>
    <button type="submit">Add Student</button>
</form>
```

Each `<input>` tag has a `name` attribute (e.g., `name="name"`). When the form is submitted, PHP reads these values using the `$_POST` superglobal array:

```php
// In insert.php — reading the submitted form values
$name   = $_POST['name'];
$course = $_POST['course'];
$email  = $_POST['email'];
```

The key inside `$_POST['...']` must match the `name` attribute of the corresponding input field.

### For the Edit form (`edit.php`):

The edit form works the same way, but it also includes a **hidden input field** to pass the student's ID along with the updated data:

```html
<input type="hidden" name="id" value="3">
```

This hidden field is not visible to the user but is essential — it tells `update.php` which record in the database to update.

---

## Guide Question 2: What SQL command is used?

Each CRUD operation uses a different SQL command. Here is how each one works in this project:

---

### CREATE — `INSERT INTO`

**File:** `insert.php`  
**When:** User submits the Add Student form

```php
$conn->query("INSERT INTO students (name, course, email)
              VALUES ('$name', '$course', '$email')");
```

`INSERT INTO` adds a **new row** to the `students` table. The column names are listed in parentheses, followed by the values to store. The `id` column is not included because it is set to `AUTO_INCREMENT` — the database assigns it automatically.

---

### READ — `SELECT *`

**File:** `index.php`  
**When:** The homepage loads and fetches all student records

```php
$result = $conn->query("SELECT * FROM students");
while ($row = $result->fetch_assoc()) {
    echo $row['name'];
}
```

`SELECT *` retrieves **all columns** from every row in the `students` table. The `while` loop then goes through each row one by one and displays the data in the HTML table.

The `edit.php` file also uses SELECT, but with a `WHERE` clause to retrieve only one specific student:

```php
$conn->query("SELECT * FROM students WHERE id=$id");
```

---

### UPDATE — `UPDATE ... SET`

**File:** `update.php`  
**When:** User submits the Edit Student form

```php
$conn->query("UPDATE students SET
                name='$name',
                course='$course',
                email='$email'
              WHERE id=$id");
```

`UPDATE` modifies an **existing row**. The `SET` clause lists which columns to change and their new values. The `WHERE id=$id` clause is critical — without it, every student record would be overwritten. It ensures only the student with the matching ID is updated.

---

### DELETE — `DELETE FROM`

**File:** `delete.php`  
**When:** User clicks the Delete button and confirms

```php
$conn->query("DELETE FROM students WHERE id=$id");
```

`DELETE FROM` removes a row from the table. Just like UPDATE, the `WHERE` clause is essential — it targets only the student with the matching ID so that no other records are accidentally removed.

---

## How Data Travels: Full Flow Diagram

```
User fills out form (add.php or edit.php)
        |
        | method="POST"  action="insert.php" or "update.php"
        v
PHP receives data via $_POST['name'], $_POST['course'], $_POST['email']
        |
        | $conn->query("INSERT / UPDATE / DELETE ...")
        v
MySQL database executes the SQL command and saves the change
        |
        | header("Location: index.php")
        v
Browser redirects to index.php
        |
        | SELECT * FROM students
        v
PHP fetches all records and builds the HTML table
        |
        v
User sees the updated table in the browser
```

---

## Summary Table

| Operation | Page | PHP File | SQL Command |
|---|---|---|---|
| Add student | `add.php` | `insert.php` | `INSERT INTO` |
| View all students | `index.php` | `index.php` | `SELECT *` |
| Edit student | `edit.php` | `update.php` | `UPDATE ... SET` |
| Delete student | `index.php` | `delete.php` | `DELETE FROM` |
