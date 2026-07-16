<?php
// Start the session to track logged-in administrator
session_start();

// Include database connection
include("db.php");

// Dashboard Protection: Check if admin is logged in
// If the session variable admin_loggedin is not set or is false, access is denied
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    // Redirect unauthorized users back to the admin login page
    header("Location: admin_login.php");
    exit();
}

// Initialize variables for the COUNT queries
$total_lost_reports = 0;
$total_found_items = 0;
$available_items = 0;
$returned_items = 0;

// Execute SQL COUNT() query for Total Lost Reports
$query_lost = "SELECT COUNT(*) as total FROM lost_items";
$result_lost = mysqli_query($conn, $query_lost);
if ($result_lost) {
    $row = mysqli_fetch_assoc($result_lost);
    $total_lost_reports = $row["total"];
}

// Execute SQL COUNT() query for Total Found Items
$query_found = "SELECT COUNT(*) as total FROM found_items";
$result_found = mysqli_query($conn, $query_found);
if ($result_found) {
    $row = mysqli_fetch_assoc($result_found);
    $total_found_items = $row["total"];
}

// Execute SQL COUNT() query for Available Found Items
$query_available = "SELECT COUNT(*) as total FROM found_items WHERE status = 'Available'";
$result_available = mysqli_query($conn, $query_available);
if ($result_available) {
    $row = mysqli_fetch_assoc($result_available);
    $available_items = $row["total"];
}

// Execute SQL COUNT() query for Returned Found Items
$query_returned = "SELECT COUNT(*) as total FROM found_items WHERE status = 'Returned'";
$result_returned = mysqli_query($conn, $query_returned);
if ($result_returned) {
    $row = mysqli_fetch_assoc($result_returned);
    $returned_items = $row["total"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Campus Lost Property</title>
    
    <!-- Import Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="admin-body">

    <!-- Professional Sidebar & Dashboard Layout Wrapper -->
    <div class="admin-layout">
        
        <!-- Professional Sidebar Navigation -->
        <aside class="admin-sidebar">
            <div class="sidebar-brand">
                <i class="fa-solid fa-shield-halved"></i> 
                <span>Admin Panel</span>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="sidebar-links">
                    <li><a href="admin_dashboard.php" class="sidebar-link active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                    <li class="sidebar-header">Management</li>
                    <li><a href="add_item.php" class="sidebar-link"><i class="fa-solid fa-plus"></i> Add Found Item</a></li>
                    <li><a href="edit_item.php" class="sidebar-link"><i class="fa-solid fa-list-check"></i> Manage Items</a></li>
                    <li><a href="#" class="sidebar-link" onclick="alert('Module pending');"><i class="fa-solid fa-file-contract"></i> View Lost Reports</a></li>
                    <li><a href="found_items.php" class="sidebar-link"><i class="fa-solid fa-eye"></i> View Found Items</a></li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <a href="logout.php" class="btn btn-danger" style="width: 100%;"><i class="fa-solid fa-power-off"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Dashboard Content Area -->
        <main class="admin-main">
            
            <!-- Dashboard Top Header -->
            <header class="admin-header fade-in">
                <div class="header-welcome">
                    <h2>Welcome, Administrator</h2>
                    <p>Here is the live status of the campus lost property registry.</p>
                </div>
                <div class="header-profile">
                    <span class="profile-email"><i class="fa-solid fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION["admin_email"]); ?></span>
                </div>
            </header>

            <!-- Statistics Grid using COUNT queries -->
            <div class="stats-grid fade-in">
                
                <!-- Card: Total Lost Reports -->
                <div class="stats-card">
                    <div class="stats-info">
                        <span class="stats-value"><?php echo $total_lost_reports; ?></span>
                        <span class="stats-label">Total Lost Reports</span>
                    </div>
                    <div class="stats-icon"><i class="fa-solid fa-bullhorn"></i></div>
                </div>

                <!-- Card: Total Found Items -->
                <div class="stats-card">
                    <div class="stats-info">
                        <span class="stats-value"><?php echo $total_found_items; ?></span>
                        <span class="stats-label">Total Found Items</span>
                    </div>
                    <div class="stats-icon"><i class="fa-solid fa-box-open"></i></div>
                </div>

                <!-- Card: Available Items -->
                <div class="stats-card">
                    <div class="stats-info">
                        <span class="stats-value"><?php echo $available_items; ?></span>
                        <span class="stats-label">Available Items</span>
                    </div>
                    <div class="stats-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                </div>

                <!-- Card: Returned Items -->
                <div class="stats-card">
                    <div class="stats-info">
                        <span class="stats-value"><?php echo $returned_items; ?></span>
                        <span class="stats-label">Returned Items</span>
                    </div>
                    <div class="stats-icon"><i class="fa-solid fa-circle-check"></i></div>
                </div>

            </div>

            <!-- Quick Actions Section -->
            <div class="section-header" style="margin-top: 3rem; text-align: left;">
                <h3 class="section-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h3>
            </div>

            <div class="card-grid fade-in">
                
                <div class="card">
                    <a href="add_item.php" class="card-link-wrapper">
                        <div class="card-icon"><i class="fa-solid fa-plus"></i></div>
                        <h3 class="card-title">Add Found Item</h3>
                        <p class="card-text">Upload images and describe items recovered on campus grounds.</p>
                        <span class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add Item</span>
                    </a>
                </div>

                <div class="card">
                    <a href="#" class="card-link-wrapper" onclick="alert('View Lost Reports module pending.');">
                        <div class="card-icon" style="color: #6366f1; background-color: rgba(99, 102, 241, 0.08);"><i class="fa-solid fa-file-contract"></i></div>
                        <h3 class="card-title">View Lost Reports</h3>
                        <p class="card-text">Check the detailed reports submitted by students who lost their property.</p>
                        <span class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-file-lines"></i> View Reports</span>
                    </a>
                </div>

                <div class="card">
                    <a href="found_items.php" class="card-link-wrapper">
                        <div class="card-icon" style="color: #f59e0b; background-color: rgba(245, 158, 11, 0.08);"><i class="fa-solid fa-images"></i></div>
                        <h3 class="card-title">View Found Items</h3>
                        <p class="card-text">Access the public gallery to test search filters and view active listings.</p>
                        <span class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-eye"></i> View Gallery</span>
                    </a>
                </div>

                <div class="card">
                    <a href="edit_item.php" class="card-link-wrapper">
                        <div class="card-icon" style="color: #10b981; background-color: rgba(16, 185, 129, 0.08);"><i class="fa-solid fa-list-check"></i></div>
                        <h3 class="card-title">Manage Items</h3>
                        <p class="card-text">Modify existing posts, manually mark property as returned, or delete records.</p>
                        <span class="btn btn-secondary" style="width: 100%;"><i class="fa-solid fa-pen-to-square"></i> Manage Database</span>
                    </a>
                </div>

            </div>
            
        </main>
    </div>

</body>
</html>
