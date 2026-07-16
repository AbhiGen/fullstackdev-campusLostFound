<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Initialize validation variables
$error_message = "";
$success_message = "";

// Check whether form was submitted
if (isset($_POST["register"])) {
    // Get form values and trim whitespace
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // Validation 1: Required fields
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required.";
    }
    // Validation 2: Email format verification
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    }
    // Validation 3: Password length check (Minimum 6 characters)
    elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    }
    // Validation 4: Password and Confirm Password matching
    elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    }
    else {
        // Prepare SQL to check duplicate email
        $check_email_query = "SELECT id FROM students WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_email_query);
        
        if ($stmt) {
            // Bind parameters
            mysqli_stmt_bind_param($stmt, "s", $email);
            // Execute statement
            mysqli_stmt_execute($stmt);
            // Store result
            mysqli_stmt_store_result($stmt);

            // Check if email already exists
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error_message = "Email is already registered.";
            }
            mysqli_stmt_close($stmt);
        }

        // If no errors so far, proceed to insert
        if (empty($error_message)) {
            // Hash the password securely using bcrypt (default algorithm)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare SQL to insert student
            $insert_query = "INSERT INTO students (name, email, password) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_query);

            if ($stmt) {
                // Bind parameters
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed_password);
                
                // Execute statement and check success
                if (mysqli_stmt_execute($stmt)) {
                    $success_message = "Registration Successful! Redirecting to login page...";
                } else {
                    $error_message = "Registration Failed. Please try again later.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $error_message = "Database error. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    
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
                    <li><a href="login.php" class="nav-link"><i class="fa-solid fa-graduation-cap"></i> Student Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Registration Section -->
    <main class="form-container">
        <div class="form-card fade-in">
            
            <!-- Header section of the form -->
            <div class="form-header">
                <h2 class="form-title">Create an Account</h2>
                <p class="form-subtitle">Register to report and claim lost items</p>
            </div>

            <!-- Error Banner -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <!-- Success Banner -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <span><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_message); ?></span>
                </div>
                
                <!-- Redirect JavaScript snippet runs after 2 seconds -->
                <script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 2000);
                </script>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" id="registerForm">
                
                <!-- Full Name field -->
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                </div>

                <!-- Email address field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your college email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>

                <!-- Password field (min length validation) -->
                <div class="form-group">
                    <label for="password" class="form-label">Password (Minimum 6 characters)</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Create a secure password" minlength="6" required>
                </div>

                <!-- Confirm Password field -->
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Verify password" required>
                </div>

                <!-- Action Button Group -->
                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" name="register" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;"><i class="fa-solid fa-user-plus"></i> Register</button>
                    <a href="index.php" class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-house"></i> Back to Home</a>
                </div>

            </form>

            <!-- Bottom redirect link -->
            <div class="form-footer-link">
                Already registered? <a href="login.php">Log in here</a>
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

    <!-- Client-side validation helper script -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(event) {
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('confirm_password').value;

            // Client-side confirm password check
            if (password !== confirmPassword) {
                alert('Passwords do not match. Please verify.');
                event.preventDefault(); // Block form submission
            }
        });
    </script>

</body>
</html>