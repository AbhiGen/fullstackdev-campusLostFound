<?php
// Start the PHP Session
session_start();

// Include database connection
include("db.php");

// Check if student is logged in by looking for student_id in session
if (!isset($_SESSION["student_id"])) {
    // If not logged in, redirect to login.php
    header("Location: login.php");
    exit();
}

// Read student_id from Session
$student_id = $_SESSION["student_id"];

// Initialize variables for success or error feedback
$error_message = "";
$success_message = "";

// Check if the form was submitted via POST
if (isset($_POST["submit_report"])) {
    
    // Get form values and trim extra whitespace to prevent empty spaces submission
    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $date_lost = $_POST["date_lost"];

    // Validate that all fields are filled
    if (empty($item_name) || empty($category) || empty($description) || empty($location) || empty($date_lost)) {
        $error_message = "All fields are required. Please fill in the details.";
    } else {
        
        // Prepare SQL Insert Query targeting the lost_items table
        $query = "INSERT INTO lost_items (student_id, item_name, category, description, location, date_lost) VALUES (?, ?, ?, ?, ?, ?)";
        
        // Initialize Prepared Statement to prevent SQL Injection
        $stmt = mysqli_prepare($conn, $query);
        
        if ($stmt) {
            // Bind parameters (i = integer for student_id, s = string for the rest)
            mysqli_stmt_bind_param($stmt, "isssss", $student_id, $item_name, $category, $description, $location, $date_lost);
            
            // Execute query
            if (mysqli_stmt_execute($stmt)) {
                // If successful, display success alert
                $success_message = "Lost item reported successfully! Redirecting to dashboard...";
                
                // Clear form fields by resetting variables
                $item_name = $category = $description = $location = $date_lost = "";
            } else {
                // Error executing the query
                $error_message = "Database error. Failed to submit report.";
            }
            
            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            // Error preparing the statement
            $error_message = "Database Error: Failed to prepare statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Lost Item - Campus Lost Property</title>
    
    <!-- Import Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Professional Navbar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="student_dashboard.php" class="nav-logo">
                <i class="fa-solid fa-magnifying-glass"></i> Campus Lost & Found Portal
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="student_dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                    <li><a href="report_lost.php" class="nav-link active"><i class="fa-solid fa-pen"></i> Report Lost Item</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="logout.php" class="nav-link" style="color: var(--primary-color); font-weight: 600;"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Form Layout -->
    <main class="form-container">
        
        <!-- White Card with Rounded Corners -->
        <div class="form-card fade-in">
            
            <div class="form-header">
                <h2 class="form-title"><i class="fa-solid fa-bullhorn" style="color: var(--primary-color);"></i> Report a Lost Item</h2>
                <p class="form-subtitle">Provide details about your lost property so we can help locate it</p>
            </div>

            <!-- Error Alert -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <!-- Success Alert & Redirect -->
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <span><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_message); ?></span>
                </div>
                
                <!-- Redirect to student_dashboard.php after 2 seconds -->
                <script>
                    setTimeout(function() {
                        window.location.href = 'student_dashboard.php';
                    }, 2000);
                </script>
            <?php endif; ?>

            <!-- HTML Form -->
            <form method="POST" action="">
                
                <!-- Item Name Input -->
                <div class="form-group">
                    <label for="item_name" class="form-label">Item Name</label>
                    <input type="text" name="item_name" id="item_name" class="form-control" placeholder="E.g., Black Leather Wallet, Dell Laptop" required value="<?php echo isset($item_name) ? htmlspecialchars($item_name) : ''; ?>">
                </div>

                <!-- Category Dropdown -->
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <option value="Wallet" <?php echo (isset($category) && $category == 'Wallet') ? 'selected' : ''; ?>>Wallet</option>
                        <option value="ID Card" <?php echo (isset($category) && $category == 'ID Card') ? 'selected' : ''; ?>>ID Card</option>
                        <option value="Mobile Phone" <?php echo (isset($category) && $category == 'Mobile Phone') ? 'selected' : ''; ?>>Mobile Phone</option>
                        <option value="Laptop" <?php echo (isset($category) && $category == 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
                        <option value="Bag" <?php echo (isset($category) && $category == 'Bag') ? 'selected' : ''; ?>>Bag</option>
                        <option value="Keys" <?php echo (isset($category) && $category == 'Keys') ? 'selected' : ''; ?>>Keys</option>
                        <option value="Watch" <?php echo (isset($category) && $category == 'Watch') ? 'selected' : ''; ?>>Watch</option>
                        <option value="Books" <?php echo (isset($category) && $category == 'Books') ? 'selected' : ''; ?>>Books</option>
                        <option value="Water Bottle" <?php echo (isset($category) && $category == 'Water Bottle') ? 'selected' : ''; ?>>Water Bottle</option>
                        <option value="Others" <?php echo (isset($category) && $category == 'Others') ? 'selected' : ''; ?>>Others</option>
                    </select>
                </div>

                <!-- Location Lost Input -->
                <div class="form-group">
                    <label for="location" class="form-label">Location Lost</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="E.g., Library Block B, Canteen" required value="<?php echo isset($location) ? htmlspecialchars($location) : ''; ?>">
                </div>

                <!-- Date Lost Input -->
                <div class="form-group">
                    <label for="date_lost" class="form-label">Date Lost</label>
                    <input type="date" name="date_lost" id="date_lost" class="form-control" required value="<?php echo isset($date_lost) ? htmlspecialchars($date_lost) : ''; ?>">
                </div>

                <!-- Description Textarea -->
                <div class="form-group">
                    <label for="description" class="form-label">Description (Identifying Features)</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Provide distinct characteristics like color, brand, or scratches..." required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                </div>

                <!-- Buttons Group -->
                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" name="submit_report" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;">
                        <i class="fa-solid fa-paper-plane"></i> Submit Report
                    </button>
                    <a href="student_dashboard.php" class="btn btn-outline" style="width: 100%;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

            </form>
        </div>
    </main>

    <!-- Professional Footer -->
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
