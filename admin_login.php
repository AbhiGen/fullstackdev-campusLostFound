<?php
// Start the session to manage login state
session_start();

// Check if admin is already logged in
// If session variable admin_loggedin is set and true, redirect to dashboard
if (isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

// Initialize error message variable
$error_message = "";

// Hardcoded Admin Credentials for validation
$admin_email_hardcoded = "admin@gmail.com";
$admin_password_hardcoded = "admin123";

// Check if the login form was submitted via POST method
if (isset($_POST["login"])) {
    // Get form inputs and trim extra whitespace from email
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Basic Validation: Ensure fields are not empty
    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } 
    else {
        // Authentication: Validate entered credentials against hardcoded values
        if ($email === $admin_email_hardcoded && $password === $admin_password_hardcoded) {
            
            // Clear student session variables to prevent cross-role session contamination
            unset($_SESSION["student_id"]);
            unset($_SESSION["student_name"]);
            unset($_SESSION["student_email"]);
            
            // Credentials are correct. Create Admin Session variables.
            $_SESSION["admin_loggedin"] = true;
            $_SESSION["admin_email"] = $email;
            
            // Redirect safely to the protected admin dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            // Invalid credentials entered
            $error_message = "Invalid Credentials. Access Denied.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Campus Lost Property</title>
    
    <!-- Import Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Professional Navbar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-magnifying-glass"></i> Campus Lost & Found Portal
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="login.php" class="nav-link"><i class="fa-solid fa-graduation-cap"></i> Student Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Container for Login Form -->
    <main class="form-container">
        <!-- White Card with rounded corners -->
        <div class="form-card fade-in" style="border-top: 4px solid var(--primary-color);">
            
            <div class="form-header">
                <div class="card-icon" style="margin: 0 auto 1rem auto; width: 80px; height: 80px; font-size: 2rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2 class="form-title">Administration Login</h2>
                <p class="form-subtitle">Enter secure credentials to access the admin portal</p>
            </div>

            <!-- Error Notification Banner -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <!-- HTML Login Form -->
            <form method="POST" action="">
                
                <!-- Email Input Group -->
                <div class="form-group">
                    <label for="email" class="form-label">Administrator Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="E.g., admin@gmail.com" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>

                <!-- Password Input Group -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter secure password" required>
                </div>

                <!-- Action Button Group -->
                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" name="login" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;">
                        <i class="fa-solid fa-right-to-bracket"></i> Secure Login
                    </button>
                    <a href="index.php" class="btn btn-outline" style="width: 100%;">
                        <i class="fa-solid fa-arrow-left"></i> Return to Homepage
                    </a>
                </div>

            </form>
        </div>
    </main>

    <!-- Professional Footer -->
    <footer class="footer">
        <div class="footer-container">
            <span class="footer-logo"><i class="fa-solid fa-shield-halved"></i> Campus Lost Property Management System</span>
            <div class="footer-copyright">
                &copy; 2026 Campus Lost Property Management System. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
