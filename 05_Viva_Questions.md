# 05. Viva Questions - Campus Lost Property Management System

## Question 1: What is the purpose of the `<meta name="viewport" ...>` tag in `index.php`?
**Answer**: It controls the dimensions and scaling of the website on mobile devices. Setting `width=device-width` makes the browser match the screen width, and `initial-scale=1.0` ensures the page is rendered at a 1:1 ratio. Without this tag, mobile devices render the page as a desktop width, making text and buttons tiny and unreadable.

---

## Question 2: Why do we use CSS Custom Properties (Variables) inside `:root`?
**Answer**: CSS variables allow us to define styles (like colors, fonts, margins) in a single place. If we need to change the primary blue color (`#2563EB`) in the future, we only have to change it once inside the `:root` rule in `style.css` rather than searching and replacing it in dozens of separate styles.

---

## Question 3: How does the responsive grid (`card-grid`) work without media queries for individual card sizes?
**Answer**: It uses `grid-template-columns: repeat(auto-fit, minmax(300px, 1fr))`. 
- `minmax(300px, 1fr)` ensures cards don't shrink below `300px` wide and grow to take equal remaining space.
- `auto-fit` automatically wraps cards onto a new line if there isn't enough screen width to support them at the minimum `300px` size, making the grid responsive.

---

## Question 4: What is the difference between `mysqli_connect` and `PDO`?
**Answer**: 
- `mysqli` (MySQL Improved) is a driver specifically designed for MySQL databases. It can be used procedurally or with object-oriented syntax.
- `PDO` (PHP Data Objects) is a database abstraction layer that supports multiple databases (MySQL, PostgreSQL, SQLite, etc.) using the exact same interface.

---

## Question 5: What does `backdrop-filter: blur(8px)` do in the navbar?
**Answer**: It applies a graphical blur effect to the area *behind* the navbar. When combined with a semi-transparent background color (`rgba(255, 255, 255, 0.95)`), it creates a high-end glassmorphism look where contents scroll behind the header blurring dynamically.

---

## Question 6: Why is `POST` method preferred over `GET` for user registration forms?
**Answer**: The `GET` method appends form data directly to the URL as a query string (e.g. `?name=John&email=john@mail.com`). This makes sensitive information like passwords visible in the browser history, server logs, and shoulder-surfing. The `POST` method sends data hidden within the HTTP request body, which is secure and has no length limits.

---

## Question 7: Why should we use `password_hash()` in PHP instead of hashing algorithms like MD5 or SHA1?
**Answer**: MD5 and SHA1 are fast cryptographic algorithms. Because they are fast, hackers can run millions of guesses per second to brute-force them using Rainbow Tables. `password_hash()` in PHP uses the `bcrypt` algorithm, which is deliberately computationally expensive and includes an auto-generated unique salt for every hash, making brute-force attacks impractical.

---

## Question 8: What is a Prepared Statement and why does it prevent SQL Injection?
**Answer**: a prepared statement separates the SQL query *structure* from the user *input values*. 
First, the SQL template is compiled on the database server. Then, user inputs are bound to placeholders (`?`) as parameters. The database engine treats these parameters strictly as data values, not executable SQL commands, neutralizing SQL injection attempts entirely.

---

## Question 9: Explain the parameters passed to `mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed_password)`.
**Answer**: 
- The first parameter is the compiled statement resource `$stmt`.
- The second parameter `"sss"` specifies the type of each parameter being bound. Here, `"s"` stands for String, meaning all three bound parameters (`$name`, `$email`, and `$hashed_password`) are strings. Other types include `"i"` for integers, `"d"` for doubles, and `"b"` for blobs.
- The remaining arguments are the variables containing the values to bind.

---

## Question 10: What does `filter_var($email, FILTER_VALIDATE_EMAIL)` do?
**Answer**: It checks if a string conforms to the RFC 822 email format specification. It ensures the email contains an `@` symbol, a valid domain name structure, and no illegal characters, providing server-side email validation.

---

## Question 11: Why is client-side validation alone insufficient for web security?
**Answer**: Client-side validation (like HTML5 `required` or JavaScript matching) is easily bypassed. A user can disable JavaScript in their browser, edit the HTML attributes using developer tools, or send a custom POST request directly using tools like Postman. Server-side validation (in PHP) is absolute because it runs on the server where the client has no control.

---

## Question 12: How does the JavaScript redirection work in `register.php`?
**Answer**: Once the database insertion succeeds, PHP outputs a `<script>` tag containing `setTimeout(function() { window.location.href = 'login.php'; }, 2000);`. The `setTimeout` function delays the redirect callback, letting the user read the success alert banner on screen for `2000` milliseconds (2 seconds) before changing the page URL.

---

## Question 13: What does the `mysqli_stmt_store_result()` function do?
**Answer**: It transfers the result set from the MySQL server to PHP memory. This allows functions like `mysqli_stmt_num_rows()` to instantly report how many rows matched the query (e.g. counting duplicates), which is only possible after the result set is downloaded locally.

---

## Question 14: What is the difference between `mysqli_query()` and prepared statement execution?
**Answer**: 
- `mysqli_query()` sends the SQL statement and input values combined in a single string, requiring parsing and execution on every call. It is vulnerable to SQL Injection if variables are concatenated.
- Prepared execution sends the SQL template first for compilation, and then sends the parameters separately, making it secure and faster for repetitive queries.

---

## Question 15: What is a Session in PHP?
**Answer**: A session is a way to store information (in variables) to be used across multiple pages of a website. Unlike cookies, session data is stored securely on the web server, and a unique session ID (often stored in a temporary cookie named `PHPSESSID` on the browser) is used to link the user to their server-side data.

---

## Question 16: What is the main difference between a Session and a Cookie?
**Answer**: 
- **Storage Location**: Session data is stored on the web server, whereas cookies are stored directly on the client's browser.
- **Security**: Sessions are highly secure because the client cannot modify their values. Cookies can be edited, manipulated, or deleted by the user, making them unsafe for sensitive authentication details.
- **Expiration**: Sessions typically expire when the user closes their browser. Cookies can have specific expiration dates set to last for days, months, or years.

---

## Question 17: Why do we call `session_start()` at the very beginning of files?
**Answer**: `session_start()` initializes session functionality in PHP. It checks if a session ID is already sent by the browser. If it is, it loads the corresponding variables into the `$_SESSION` superglobal array. If not, it creates a brand new session and sends a new session cookie to the browser. It must be called before any HTML headers or content are output.

---

## Question 18: What is the purpose of `password_verify()`?
**Answer**: It checks if a plaintext password matches a secure hashed password generated by `password_hash()`. It handles bcrypt salt extraction and execution timing dynamically, preventing timing attacks.

---

## Question 19: Explain how we protect secure pages like `student_dashboard.php` from unauthorized access.
**Answer**: We write a conditional check at the top of the file:
```php
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}
```
If a user tries to access the dashboard URL directly, the system detects that the `student_id` session variable is missing and immediately redirects them back to the login page, calling `exit()` to stop rendering any secure layout.

---

## Question 20: What happens if `session_start()` is removed from a page that uses `$_SESSION` variables?
**Answer**: The `$_SESSION` superglobal array will not be initialized and will behave like an empty, local array. The script won't be able to retrieve any logged-in user data, causing authentication checks to fail and redirecting everyone to the login page.

---

## Question 21: Why do we call `exit()` immediately after a `header("Location: ...")` redirect in PHP?
**Answer**: The `header()` function sends an HTTP redirect header to the client, but it **does not** stop execution of the PHP script. If `exit()` or `die()` is omitted, the server will continue to compile and execute the rest of the page (and potentially leak sensitive data or perform actions) before the browser actually changes the URL.

---

## Question 22: What is the difference between `session_unset()` and `session_destroy()`?
**Answer**: 
- `session_unset()` clears the values of all variables currently registered in the active session (`$_SESSION` array becomes empty), but keeps the session active on the server.
- `session_destroy()` deletes the session record from the server's file system completely.

---

## Question 23: How does the logout flow work?
**Answer**: When `logout.php` is opened, we call `session_start()` to bind the active session. Then we call `session_unset()` to wipe the data, followed by `session_destroy()` to kill the session file on the server. Finally, the browser is redirected to the public homepage `index.php`.

---

## Question 24: What is `htmlspecialchars()` and why is it used on the dashboard?
**Answer**: It converts special HTML characters into their corresponding HTML entities (e.g. `<` becomes `&lt;`). We use it when printing `$_SESSION['student_name']` to prevent Cross-Site Scripting (XSS) attacks in case a student inputs HTML or JavaScript code as their name during registration.

---

## Question 25: What is the default name of the cookie PHP uses to store the Session ID?
**Answer**: The default cookie name is `PHPSESSID`. It holds the 32-character hexadecimal session identifier.

---

## Question 26: What is a session hijacking attack?
**Answer**: It is an exploit where an attacker steals or guesses another user's active session ID cookie (`PHPSESSID`), allowing them to impersonate the victim and gain unauthorized access to secure pages without entering credentials.

---

## Question 27: Explain the role of `mysqli_stmt_get_result()` in the login logic.
**Answer**: It retrieves the result set from a prepared statement execution as a standard `mysqli_result` object. This allows us to use row-fetching functions like `mysqli_fetch_assoc()` to read columns like password and name easily.

---

## Question 28: Why do we redirect a student to a dashboard after a successful login instead of showing the page on the same URL?
**Answer**: It follows the Post-Redirect-Get pattern. If a page with a login form doesn't redirect, reloading the dashboard later would prompt the browser to re-submit the POST form, potentially attempting multiple log-in actions or throwing warnings. Redirecting changes the URL, preventing re-submission warnings.

---

## Question 29: How do you verify if database connection is successful procedurally?
**Answer**: By checking if the connection variable is false: `if (!$conn)`. You can print `mysqli_connect_error()` to identify the exact cause of failure.

---

## Question 30: What is the purpose of the `required` attribute in HTML5 inputs?
**Answer**: It is a client-side validation attribute that prevents form submission if the input field is empty, providing immediate feedback to the user without sending a request to the server.

---

## Question 31: How do we extract file extensions in PHP?
**Answer**: By calling `pathinfo($filename, PATHINFO_EXTENSION)`. We typically wrap this in `strtolower()` to handle uppercase file suffixes (like `.PNG` or `.JPG`) consistently during comparison.

---

## Question 32: Explain the role of `move_uploaded_file()` and why it is secure.
**Answer**: During HTTP POST file uploads, PHP stores the files in a temporary system directory with a random temporary name. `move_uploaded_file()` verifies that the file was indeed uploaded via HTTP POST (preventing local file inclusion exploits) and moves it to our designated target path (e.g. `uploads/`).

---

## Question 33: Why do we rename uploaded files using `time() . "_" . $filename`?
**Answer**: If two different users upload different files containing the exact same name (e.g. `image.png`), the second upload will overwrite the first one. Prefixing with the Unix epoch timestamp (`time()`) guarantees a unique filename, preventing file collisions.

---

## Question 34: What is the SQL `LIKE` operator and why do we use `%` wildcards?
**Answer**: The `LIKE` operator is used in a `WHERE` clause to search for a specified pattern in a column. The `%` wildcard character represents zero, one, or multiple characters. For example, `LIKE '%wallet%'` matches 'Leather wallet', 'wallet red', or 'blackwallet'.

---

## Question 35: Explain how a prepared statement handles a `LIKE` search query.
**Answer**: The SQL template is prepared with placeholders: `WHERE item_name LIKE ?`. When binding, we concatenate wildcards around the search keyword: `$param = "%" . $search . "%"`, and bind this parameter to the statement, preserving input isolation.

---

## Question 36: What is the difference between `$_FILES['image']['name']` and `$_FILES['image']['tmp_name']`?
**Answer**: 
- `$_FILES['image']['name']` holds the original name of the file uploaded by the client (e.g. `mydevice.png`).
- `$_FILES['image']['tmp_name']` holds the temporary path on the web server where the uploaded file is stored before being moved (e.g. `C:\Windows\Temp\php123A.tmp`).

---

## Question 37: What is the purpose of `enctype="multipart/form-data"` in a `<form>` tag?
**Answer**: It is a required encoding type attribute when a form contains file upload elements (`<input type="file">`). Without this attribute, the browser only sends the filename as a text string, and the actual file content is not sent to the server.

---

## Question 38: What does the PHP function `unlink()` do?
**Answer**: It deletes a file from the server's filesystem. We use it to delete old images when an item's image is updated or when the item listing is deleted, keeping the server storage clean.

---

## Question 39: Explain the prepared statement UPDATE query used in `edit_item.php`.
**Answer**: It pre-compiles the template: `UPDATE found_items SET item_name = ?, category = ? WHERE id = ?`. The parameters are bound as `"ssi"` (string, string, integer) and executed.

---

## Question 40: Why do we write `onclick="return confirm(...);"` on the delete button?
**Answer**: It calls a JavaScript confirmation modal. If the user clicks "Cancel", the JavaScript returns `false`, which cancels the default link click action and prevents accidental deletion. If they click "OK", it returns `true` and processes the delete URL request.
