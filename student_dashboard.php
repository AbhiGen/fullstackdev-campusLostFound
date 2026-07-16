<?php
// Start the session
session_start();

// Dashboard Protection: Check if student session ID exists
if (!isset($_SESSION["student_id"])) {
    // If not logged in, force redirect to the login screen
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    
    <!-- Import Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- 1. Navigation Bar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="student_dashboard.php" class="nav-logo">
                <i class="fa-solid fa-magnifying-glass"></i> Campus Lost & Found Portal
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="student_dashboard.php" class="nav-link active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    <li><a href="logout.php" class="nav-link" style="color: var(--primary-color); font-weight: 600;"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- 2. Main Workspace Layout -->
    <main class="main-content">
        
        <!-- Welcome Banner Section -->
        <section class="dashboard-welcome fade-in">
            <div class="welcome-text">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION["student_name"]); ?>!</h1>
                <p>Manage your lost claims and browse found items inside the campus network.</p>
            </div>
            <!-- Quick actions panel -->
            <div>
                <a href="logout.php" class="btn btn-outline"><i class="fa-solid fa-power-off"></i> Sign Out</a>
            </div>
        </section>

        <!-- Section header for workspace grid -->
        <div class="section-header" style="margin-bottom: 2rem;">
            <h2 class="section-title"><i class="fa-solid fa-graduation-cap"></i> Student Workspace</h2>
            <p class="section-subtitle">Select an action to proceed</p>
        </div>

        <!-- 4-Card Dashboard Grid -->
        <div class="card-grid fade-in">
            
            <!-- Card 1: Report Lost Item -->
            <div class="card">
                <a href="report_lost.php" class="card-link-wrapper">
                    <div class="card-icon"><i class="fa-solid fa-pen" style="color: var(--primary-color);"></i></div>
                    <h3 class="card-title">Report Lost Item</h3>
                    <p class="card-text">
                        Lost something on campus? Submit a detailed listing with location and descriptions to help security locate it.
                    </p>
                    <span class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Create Report</span>
                </a>
            </div>

            <!-- Card 2: View Found Items -->
            <div class="card">
                <a href="found_items.php" class="card-link-wrapper">
                    <div class="card-icon"><i class="fa-solid fa-box-archive" style="color: #f59e0b;"></i></div>
                    <h3 class="card-title">View Found Items</h3>
                    <p class="card-text">
                        Browse real-time listings of property found across classrooms, labs, and grounds, and make owner claims.
                    </p>
                    <span class="btn btn-secondary" style="width: 100%;"><i class="fa-solid fa-eye"></i> Browse Gallery</span>
                </a>
            </div>

            <!-- Card 3: View My Reports -->
            <div class="card">
                <a href="view_reports.php" class="card-link-wrapper">
                    <div class="card-icon"><i class="fa-solid fa-file-invoice" style="color: #10b981;"></i></div>
                    <h3 class="card-title">View My Reports</h3>
                    <p class="card-text">
                        View, edit, or delete the lost item reports that you have previously submitted to the system.
                    </p>
                    <span class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-list-check"></i> Manage Reports</span>
                </a>
            </div>

            <!-- Card 4: Logout -->
            <div class="card">
                <a href="logout.php" class="card-link-wrapper">
                    <div class="card-icon" style="color: #dc2626; background-color: rgba(220, 38, 38, 0.08);"><i class="fa-solid fa-door-open"></i></div>
                    <h3 class="card-title">Logout</h3>
                    <p class="card-text">
                        End your authenticated session securely. Always sign out when using shared campus lab computers.
                    </p>
                    <span class="btn btn-outline" style="width: 100%; border-color: rgba(220, 38, 38, 0.4); color: #dc2626;"><i class="fa-solid fa-power-off"></i> Sign Out</span>
                </a>
            </div>

        </div>
    </main>

    <!-- 3. Footer Section -->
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