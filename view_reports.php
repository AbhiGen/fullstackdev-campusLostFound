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

// Check for redirection messages
if (isset($_GET["update_success"])) {
    $success_message = "Your lost report was updated successfully!";
}
if (isset($_GET["delete_success"])) {
    $success_message = "Your lost report was deleted successfully!";
}

// Fetch all lost reports submitted by this student
$query = "SELECT id, item_name, category, description, location, date_lost, created_at 
          FROM lost_items 
          WHERE student_id = ? 
          ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $query);
$result = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $error_message = "Database error. Failed to retrieve your reports.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Submitted Reports - Campus Lost Property</title>
    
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
                    <li><a href="report_lost.php" class="nav-link"><i class="fa-solid fa-pen"></i> Report Lost</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="logout.php" class="nav-link" style="color: var(--primary-color); font-weight: 600;"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Workspace Layout -->
    <main class="main-content">
        
        <!-- Header Section -->
        <div class="section-header" style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 class="section-title"><i class="fa-solid fa-file-invoice" style="color: var(--primary-color);"></i> My Lost Reports</h2>
                <p class="section-subtitle">Manage or view the reports you have submitted to search for your lost belongings</p>
            </div>
            <div>
                <a href="report_lost.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> New Report</a>
            </div>
        </div>

        <!-- Success/Error Feedback Alerts -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success" style="margin-bottom: 2rem;">
                <span><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_message); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger" style="margin-bottom: 2rem;">
                <span><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <!-- Lost Reports Grid Layout -->
        <div class="card-grid fade-in">
            <?php 
            if ($result && mysqli_num_rows($result) > 0): 
                while ($row = mysqli_fetch_assoc($result)): 
            ?>
                <!-- Individual Lost Item Card -->
                <article class="item-card">
                    <div class="item-card-body" style="padding-top: 1.5rem;">
                        <div class="item-card-header">
                            <h3 class="item-title"><?php echo htmlspecialchars($row["item_name"]); ?></h3>
                            <span class="badge badge-available" style="background-color: #f59e0b; color: white;">Lost</span>
                        </div>

                        <!-- Category Pill -->
                        <span class="item-category"><?php echo htmlspecialchars($row["category"]); ?></span>
                        
                        <!-- Description text -->
                        <p class="item-desc" style="min-height: 50px;"><?php echo htmlspecialchars($row["description"]); ?></p>
                        
                        <!-- Card Metadata -->
                        <ul class="item-meta-list" style="margin-top: 1rem;">
                            <li class="item-meta-item">
                                <span class="item-meta-label"><i class="fa-solid fa-location-dot"></i> Location Lost:</span>
                                <span><?php echo htmlspecialchars($row["location"]); ?></span>
                            </li>
                            <li class="item-meta-item">
                                <span class="item-meta-label"><i class="fa-solid fa-calendar-days"></i> Date Lost:</span>
                                <span><?php echo htmlspecialchars(date("d M Y", strtotime($row["date_lost"]))); ?></span>
                            </li>
                        </ul>
                        
                        <!-- Edit & Delete buttons inside card -->
                        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem; border-top: 1px solid var(--border-color); padding-top: 1rem;">
                            <a href="edit_report.php?id=<?php echo $row["id"]; ?>" class="btn btn-outline btn-sm" style="flex: 1; text-align: center;"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                            <a href="delete_report.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" style="flex: 1; text-align: center;" onclick="return confirm('Are you sure you want to delete this report? This action cannot be undone.');"><i class="fa-solid fa-trash-can"></i> Delete</a>
                        </div>
                    </div>
                </article>
            <?php 
                endwhile; 
            else: 
            ?>
                <!-- Empty state feedback -->
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background-color: var(--card-bg); border-radius: var(--border-radius); border: 1px dashed var(--border-color);">
                    <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-muted);"><i class="fa-solid fa-file-invoice"></i></div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">No Lost Reports Found</h3>
                    <p style="color: var(--text-muted);">You have not reported any lost property yet.</p>
                    <a href="report_lost.php" class="btn btn-primary" style="margin-top: 1.5rem;"><i class="fa-solid fa-plus"></i> Submit Your First Report</a>
                </div>
            <?php endif; ?>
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
<?php
if ($stmt) {
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
