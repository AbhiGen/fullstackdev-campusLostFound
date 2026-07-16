<?php
// Start the PHP Session
session_start();

// Include database connection
include("db.php");

// If student is already logged in, redirect them directly to the dashboard
if (isset($_SESSION["student_id"])) {
    header("Location: student_dashboard.php");
    exit();
}

// Initialize error message feedback variable
$error_message = "";

// Check whether the form was submitted via the Login button
if (isset($_POST["login"])) {
    // Get form inputs and trim email address
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Validation: Check for empty inputs
    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        // Prepare SQL to fetch student record matching the email
        $query = "SELECT id, name, email, password FROM students WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            // Bind input email as parameter string ("s")
            mysqli_stmt_bind_param($stmt, "s", $email);
            
            // Execute prepared statement
            mysqli_stmt_execute($stmt);
            
            // Get query results
            $result = mysqli_stmt_get_result($stmt);

            // Check if student with that email exists
            if ($row = mysqli_fetch_assoc($result)) {
                // Verify if the input password matches the hashed password in database
                if (password_verify($password, $row["password"])) {
                    // Password matches. Create session variables
                    // Clear admin session variables to prevent cross-role session contamination
                    unset($_SESSION["admin_loggedin"]);
                    unset($_SESSION["admin_email"]);
                    
                    $_SESSION["student_id"] = $row["id"];
                    $_SESSION["student_name"] = $row["name"];
                    $_SESSION["student_email"] = $row["email"];

                    // Redirect to student workspace dashboard
                    header("Location: student_dashboard.php");
                    exit();
                } else {
                    // Password does not match
                    $error_message = "Invalid Email or Password.";
                }
            } else {
                // Email address not found in database
                $error_message = "Invalid Email or Password.";
            }
            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    
    <!-- Import Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-magnifying-glass"></i> Campus Lost & Found Portal
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="register.php" class="nav-link"><i class="fa-solid fa-user-plus"></i> Student Register</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Login Section -->
    <main class="form-container">
        <div class="form-card fade-in">
            
            <!-- Header inside form card -->
            <div class="form-header">
                <h2 class="form-title">Student Login</h2>
                <p class="form-subtitle">Enter credentials to access your dashboard</p>
            </div>

            <!-- Error Banner -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST">
                
                <!-- Email Input field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your college email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>

                <!-- Password Input field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
                </div>

                <!-- Action Button Group -->
                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
                    <a href="index.php" class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-house"></i> Back to Home</a>
                </div>

            </form>

            <!-- Bottom redirect link -->
            <div class="form-footer-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>

        </div>
    </main>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-container">
            <span class="footer-logo"><i class="fa-solid fa-magnifying-glass"></i> Campus Lost Property Management System</span>
            <div class="footer-copyright">
                &copy; 2026 Campus Lost Property Management System. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>