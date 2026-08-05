# Patient Appointment System (PHP + MySQL)

A simple beginner-friendly CRUD project. Good for interviews — every file
does ONE clear job.

## Files
| File | What it does |
|---|---|
| `database.sql` | Creates the database + `patients` table |
| `db.php` | Connects PHP to MySQL |
| `index.php` | Shows the form + list of patients (Save / Edit / Delete links) |
| `save.php` | Inserts a new patient OR updates an existing one |
| `delete.php` | Deletes a patient by id |
| `get_districts.php` | AJAX endpoint — returns districts for the chosen state |
| `script.js` | Runs the AJAX call when State dropdown changes |
| `style.css` | Basic styling |

## How to run it (XAMPP / WAMP / LAMP)
1. Install XAMPP (or any server with PHP + MySQL) and start **Apache** and **MySQL**.
2. Copy this whole `patient_appointment_system` folder into `htdocs` (XAMPP) or `www` (WAMP).
3. Open **phpMyAdmin** (http://localhost/phpmyadmin), click "Import" (or SQL tab),
   and run the contents of `database.sql`. This creates `patient_db` and the `patients` table.
4. If your MySQL username/password is different from `root` / (blank), edit `db.php`.
5. Open your browser and go to: `http://localhost/patient_appointment_system/index.php`

## How the flow works (good to explain in an interview)
1. **Save**: `index.php` form submits to `save.php`. Since the hidden `id` field is empty,
   `save.php` runs an `INSERT`, then redirects back to `index.php`.
2. **List (OUTPUT table)**: `index.php` runs `SELECT * FROM patients` and loops through
   rows with `while (mysqli_fetch_assoc(...))` to build the table.
3. **Edit**: clicking "Edit" reloads `index.php?edit_id=5`. The page fetches that patient's
   row and pre-fills the form (hidden `id` field now has a value). Submitting now runs an
   `UPDATE` instead of `INSERT`.
4. **Delete**: clicking "Delete" calls `delete.php?id=5`, which deletes the row and redirects back.
5. **State → District (AJAX)**: when you pick a State, `script.js` calls
   `get_districts.php?state=Tamil Nadu` in the background (no page reload) and fills
   the District dropdown with the matching options.

## Concepts this project demonstrates
- CRUD (Create, Read, Update, Delete)
- Form handling with `$_POST` and `$_GET`
- Basic SQL injection protection with `mysqli_real_escape_string`
- AJAX with plain JavaScript `fetch()` (no jQuery needed)
- Dependent dropdowns (State → District)
- HTML5 built-in validation (`required`, `pattern`, `type="date"`, `type="email"`)
