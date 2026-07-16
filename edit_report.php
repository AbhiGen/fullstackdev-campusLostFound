<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Safeguard: Restrict access to authenticated students only
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["student_id"];
$error_message = "";
$success_message = "";
$edit_mode = false;
$report = null;

// Validate that report ID is provided in URL
if (isset($_GET["id"])) {
    $report_id = intval($_GET["id"]);

    // Fetch report details and ensure it belongs to the logged-in student
    $query = "SELECT id, item_name, category, description, location, date_lost 
              FROM lost_items 
              WHERE id = ? AND student_id = ?";
              
    $stmt = mysqli_prepare($conn, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $report_id, $student_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $report = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if ($report) {
        $edit_mode = true;
    } else {
        $error_message = "Report not found or access denied.";
    }
} else {
    header("Location: view_reports.php");
    exit();
}

// Handle Form Submission (POST update)
if (isset($_POST["update_report"]) && $edit_mode) {
    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $date_lost = $_POST["date_lost"];

    // Validation: Ensure all fields are filled
    if (empty($item_name) || empty($category) || empty($description) || empty($location) || empty($date_lost)) {
        $error_message = "All fields are required.";
    } else {
        // Update query
        $update_query = "UPDATE lost_items 
                         SET item_name = ?, category = ?, description = ?, location = ?, date_lost = ? 
                         WHERE id = ? AND student_id = ?";
                         
        $stmt = mysqli_prepare($conn, $update_query);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssii", $item_name, $category, $description, $location, $date_lost, $report_id, $student_id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: view_reports.php?update_success=1");
                exit();
            } else {
                $error_message = "Failed to update database record.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Database error. Failed to prepare statement.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lost Report - Campus Lost Property</title>
    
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
                    <li><a href="view_reports.php" class="nav-link active"><i class="fa-solid fa-file-invoice"></i> My Reports</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="logout.php" class="nav-link" style="color: var(--primary-color); font-weight: 600;"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Form Section -->
    <main class="form-container">
        <div class="form-card fade-in">
            
            <div class="form-header">
                <h2 class="form-title"><i class="fa-solid fa-pen-to-square" style="color: var(--primary-color);"></i> Edit Lost Report</h2>
                <p class="form-subtitle">Modify details of your reported lost property</p>
            </div>

            <!-- Error Banner -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($edit_mode): ?>
                <!-- HTML Edit Form -->
                <form method="POST" action="">
                    
                    <!-- Item Name Input -->
                    <div class="form-group">
                        <label for="item_name" class="form-label">Item Name</label>
                        <input type="text" name="item_name" id="item_name" class="form-control" required value="<?php echo htmlspecialchars($report["item_name"]); ?>">
                    </div>

                    <!-- Category Dropdown -->
                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-control" required>
                            <option value="Wallet" <?php echo ($report["category"] == 'Wallet') ? 'selected' : ''; ?>>Wallet</option>
                            <option value="ID Card" <?php echo ($report["category"] == 'ID Card') ? 'selected' : ''; ?>>ID Card</option>
                            <option value="Mobile Phone" <?php echo ($report["category"] == 'Mobile Phone') ? 'selected' : ''; ?>>Mobile Phone</option>
                            <option value="Laptop" <?php echo ($report["category"] == 'Laptop') ? 'selected' : ''; ?>>Laptop</option>
                            <option value="Bag" <?php echo ($report["category"] == 'Bag') ? 'selected' : ''; ?>>Bag</option>
                            <option value="Keys" <?php echo ($report["category"] == 'Keys') ? 'selected' : ''; ?>>Keys</option>
                            <option value="Watch" <?php echo ($report["category"] == 'Watch') ? 'selected' : ''; ?>>Watch</option>
                            <option value="Books" <?php echo ($report["category"] == 'Books') ? 'selected' : ''; ?>>Books</option>
                            <option value="Water Bottle" <?php echo ($report["category"] == 'Water Bottle') ? 'selected' : ''; ?>>Water Bottle</option>
                            <option value="Others" <?php echo ($report["category"] == 'Others') ? 'selected' : ''; ?>>Others</option>
                        </select>
                    </div>

                    <!-- Location Lost Input -->
                    <div class="form-group">
                        <label for="location" class="form-label">Location Lost</label>
                        <input type="text" name="location" id="location" class="form-control" required value="<?php echo htmlspecialchars($report["location"]); ?>">
                    </div>

                    <!-- Date Lost Input -->
                    <div class="form-group">
                        <label for="date_lost" class="form-label">Date Lost</label>
                        <input type="date" name="date_lost" id="date_lost" class="form-control" required value="<?php echo htmlspecialchars($report["date_lost"]); ?>">
                    </div>

                    <!-- Description Textarea -->
                    <div class="form-group">
                        <label for="description" class="form-label">Description (Identifying Features)</label>
                        <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($report["description"]); ?></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="form-group" style="margin-top: 2rem;">
                        <button type="submit" name="update_report" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;">
                            <i class="fa-solid fa-save"></i> Save Changes
                        </button>
                        <a href="view_reports.php" class="btn btn-outline" style="width: 100%;">
                            <i class="fa-solid fa-xmark"></i> Cancel
                        </a>
                    </div>

                </form>
            <?php else: ?>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="view_reports.php" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i> Back to My Reports</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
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
<?php
mysqli_close($conn);
?>
