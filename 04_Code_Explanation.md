# 04. Code Explanation - Campus Lost Property Management System

## 1. `db.php` (Database Connection)
This file establishes a connection to the MySQL database engine.
- `mysqli_connect("localhost", "root", "", "campus_lost_found")`: Connects to the MySQL database on the local machine (`localhost`) with username `root`, empty password ``, and targets the `campus_lost_found` schema.
- `if (!$conn)`: Verifies if the connection succeeded. If it fails, `die("Database Connection Failed")` stops execution immediately and prints an error message.

---

## 2. `index.php` (Home / Landing Page)
The homepage uses HTML5 semantic structure integrated with our custom global stylesheet.

- **`<link rel="stylesheet" href="css/style.css">`**: Links the styled visual rules to the document.
- **`<header class="navbar">` & `<nav>`**: Defines the sticky navigation bar containing the logo/portal name and shortcuts to standard login/found listings. Includes Font Awesome classes like `<i class="fa-solid fa-magnifying-glass"></i>` for visual indicators.
- **`<section class="hero">`**: The prominent greeting area. Contains:
  - `.hero-badge`: Mentions the formal project name.
  - `h1` and `p`: Catches user attention and explains the system's role.
  - `.btn-group`: Houses navigation buttons for students and browsers to log in, register, or browse found items.
- **`<main class="main-content">`**: Holds the main core portal blocks:
  - `.card-grid`: A grid containing three distinct card links directing users based on their target action (Student Portal, View Found Items gallery, Admin Panel).
- **`<footer>`**: Contains copyright and administrative links. Uses Flexbox layout to stay styled and aligned.

---

## 3. `css/style.css` (Reusable Style Sheet)
- **`@import url(...)`**: Automatically pulls the Google Font `Inter` from CDN.
- **`:root` Variables**: Houses CSS custom properties (`--primary-color`, `--bg-color`, etc.). Modifying these tokens in `:root` changes the appearance across all linked pages instantly.
- **`min-height: 100vh` & `flex: 1`**: Ensures the footer stays at the bottom of the window, even on short pages with minimal content (Sticky Footer).
- **`backdrop-filter: blur(8px)`**: Blurs elements behind the navigation bar as you scroll, creating a premium glass-morphic visual effect.
- **`display: grid` & `grid-template-columns: repeat(auto-fit, minmax(300px, 1fr))`**: Creates a responsive grid layout. The columns will adapt, fit, and stack into a single column automatically on screens narrower than `768px` without requiring complex JavaScript logic.
- **`transition: all 0.3s` & `transform: translateY(-5px)`**: Smoothly lifts the feature cards and changes borders when hovered over to provide dynamic, interactive feedback.
- **`.stats-grid` & `.stats-card`**: A responsive dashboard metrics template that scales indicator numbers, aligns icons, and dynamically applies coloring (e.g. green for returned, orange for total found).
- **`@keyframes fadeIn`**: Renders fade-in CSS animations on card segments when pages load, enhancing user engagement.

---

## 4. `register.php` (Student Registration)
This page manages account registration. Below is an explanation of its core logic blocks:

### PHP Processing Block (Server-Side)
1. **Form Submission Check**: `if (isset($_POST["register"]))` verifies that the post request was initiated by clicking the Register submit button.
2. **Retrieving & Sanitizing Data**: `trim($_POST["name"])` strips unwanted leading and trailing spaces from text inputs, preventing registration with accidental spaces.
3. **Data Validation rules**:
   - `empty()` checks verify all fields are populated.
   - `filter_var($email, FILTER_VALIDATE_EMAIL)` uses built-in PHP filters to confirm the string follows standard email conventions.
   - `strlen($password) < 6` checks that the selected password meets the minimum length requirement.
   - `$password !== $confirm_password` checks that the user typed their password correctly twice.
4. **Checking Email Duplicates using Prepared Statements**:
   - Query: `SELECT id FROM students WHERE email = ?`
   - `mysqli_prepare($conn, ...)` pre-compiles the query on the database server.
   - `mysqli_stmt_bind_param($stmt, "s", $email)` binds the variable `$email` as a string ("s"). This isolates input values from the SQL statement structure, preventing SQL Injection attacks.
   - `mysqli_stmt_store_result($stmt)` caches the output results on PHP's end.
   - `mysqli_stmt_num_rows($stmt) > 0` checks if any row matched the email. If so, an error is generated.
5. **Password Hashing**:
   - `password_hash($password, PASSWORD_DEFAULT)` uses standard bcrypt algorithm with auto-managed salts. The resulting 60-character string is secure and cannot be reversed back to plaintext.
6. **Inserting User Data**:
   - Prepared statement: `INSERT INTO students (name, email, password) VALUES (?, ?, ?)`
   - Binds name, email, and the hashed password string as `"sss"`.
7. **Success Action & Javascript Redirect**:
   - If execution succeeds, a success banner displays.
   - A `<script>` tag triggers a Javascript `setTimeout()` function, directing the browser to `login.php` after `2000` milliseconds (2 seconds).

### HTML Layout Structure
- **Container wrappers**: Uses `.form-container` and `.form-card` to draw a centered, rounded white card with a clean shadow effect.
- **Inputs**: Form uses `<input type="text">` for name, `<input type="email">` for validation triggers, and `<input type="password">` to obscure text. All inputs carry the `required` attribute.
- **Mismatch JS Handler**: Added an event listener on the form's `submit` event to compare the values of the Password and Confirm Password inputs. If they do not match, it triggers an `alert()` and calls `event.preventDefault()` to stop the form from sending invalid data to the server.

---

## 5. `login.php` (Student Login)
This file handles user validation against database credentials:
- **Logged-in Check**: `if (isset($_SESSION["student_id"]))` redirects already authenticated users to the dashboard.
- **Credential Matching**:
  - Compiles a prepared SELECT statement mapping the submitted email address.
  - If a student profile matches the email, `password_verify($password, $row["password"])` is evaluated. It decrypts the password hash and checks if it matches the plaintext input.
  - If verified, session values are initialized: `$_SESSION["student_id"]`, `$_SESSION["student_name"]`, and `$_SESSION["student_email"]`.
  - The script redirects the browser immediately to `student_dashboard.php` using `header("Location: ...")`.

---

## 6. `student_dashboard.php` (Student Workspace)
The dashboard represents the core workspace for authenticated student actions:
- **Workspace Safeguard**: The script calls `session_start()` and immediately validates:
  `if (!isset($_SESSION["student_id"])) { header("Location: login.php"); exit(); }`
  This blocks any user who is not logged in from viewing the page.
- **Dynamic Welcome Banner**: Grabs the user's name directly from session storage and renders it inside `<h1>` using `htmlspecialchars()` to prevent Cross-Site Scripting (XSS) attacks.
- **4-Card Grid Layout**: Renders clean, hoverable card links directing students to Report a Lost Item, Browse Found Items, check Profile parameters, or Logout.



---

## 7. `logout.php` (Session Termination)
Terminates the student's authenticated session:
- **`session_unset()`**: Clears all active variables stored in `$_SESSION`.
- **`session_destroy()`**: Erases the session data on the web server completely.
- **Home redirection**: Sends the browser back to `index.php`.

---

## 8. `add_item.php` (Admin Add Found Item)
Enables college office administration to log newly recovered items:
- **Security Check**: Restricts access using the administrative session variable `$_SESSION["admin_loggedin"]`.
- **Image Upload validation**:
  - Checks filename suffix against `['jpg', 'jpeg', 'png']` to prevent script file uploads (e.g. `.php` files).
  - Renames the file utilizing `time() . "_" . $filename` to prevent collisions.
  - Transfers the temporary HTTP post file from system temp to the `uploads/` folder using `move_uploaded_file()`.
- **Database Write**: Executes a prepared SQL statement: `INSERT INTO found_items (...) VALUES (?, ?, ?, ?, ?, ?, ?)` using `"sssssss"` bound parameters.

---

## 9. `found_items.php` (Found Items Grid & Search)
Allows public visitors and students to search and view listed objects:
- **SQL LIKE search**: Formulates search queries filtering item name, category, or location matching the wildcard string `%keyword%` via `mysqli_stmt_bind_param`.
- **Display logic**: Pulls records and displays them inside responsive `.item-card` structures, loading thumbnails from the `uploads/` folder.
- **Dynamic badges**: Renders status as capsule badges (green Available badge vs gray Returned badge).

---

## 10. `edit_item.php` & `delete_item.php` (Admin Manage Listings)
Admin portal functions for editing, toggling statuses, or deleting found property listings:
- **Professional Table View**: If `edit_item.php` is opened without an ID, it lists all database records in a responsive table displaying current thumbnails, text details, status badges, and action buttons.
- **Toggling status**: Quick action `edit_item.php?action=returned&id=X` triggers a prepared SQL update `UPDATE found_items SET status = 'Returned' WHERE id = ?`.
- **Form Edit View**: Opens a detailed edit form with pre-filled inputs. Supports changing text inputs or selecting a new replacement image.
- **Secure Deletion**: `delete_item.php?id=X` retrieves the record first to delete the physical image from the `uploads/` folder using PHP `unlink()`, and then deletes the row via prepared DELETE statement.
- **Confirmations**: Employs inline JavaScript confirmation triggers (`onclick="return confirm(...);"`) on both Delete and Status actions.

---

## 11. `admin_dashboard.php` (Admin Dashboard & Statistics Panel)
The central administrative portal of the application:
- **Metrics Aggregates**:
  - Employs database operations utilizing SQL `COUNT(*)` to fetch real-time listing numbers.
  - Returns: Total Lost Reports (query on `items` table where `type = 'lost'`), Total Found Items (query on `found_items` table), Returned Items (where status is `Returned`), and Available Items (where status is `Available`).
- **Dashboard Layout**:
  - Incorporates the 4 metrics cards displaying aggregate numerical metrics alongside vector Font Awesome icons.
  - Displays quick access cards representing common admin options (Add Found Item, Manage Listings, View Public directory, Logout).
