<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Initialize search variable
$search_query = "";

// Check if search keyword is provided in the GET URL parameter
if (isset($_GET["search"])) {
    $search_query = trim($_GET["search"]);
}

// Check whether search query is active
if ($search_query !== "") {
    // SECURITY: Use SQL LIKE operator inside prepared statement to prevent SQL Injection
    // The query checks if the keyword matches item_name, category, or location columns
    $sql = "SELECT id, item_name, category, description, location, date_found, image, status 
            FROM found_items 
            WHERE item_name LIKE ? OR category LIKE ? OR location LIKE ? 
            ORDER BY id DESC";
            
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        // Formulate wildcards for partial pattern matching (e.g. %keys%)
        $wildcard_search = "%" . $search_query . "%";
        
        // Bind parameters: 3 string placeholders ("sss")
        mysqli_stmt_bind_param($stmt, "sss", $wildcard_search, $wildcard_search, $wildcard_search);
        
        // Execute compiled statement
        mysqli_stmt_execute($stmt);
        
        // Fetch matching row results
        $result = mysqli_stmt_get_result($stmt);
    }
} else {
    // If no search is performed, retrieve all listed items sorted by newest entry
    $sql = "SELECT id, item_name, category, description, location, date_found, image, status 
            FROM found_items 
            ORDER BY id DESC";
            
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Found Items - Campus Lost Property</title>
    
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
                    <li><a href="found_items.php" class="nav-link active"><i class="fa-solid fa-list"></i> Found Items</a></li>
                    
                    <!-- Conditional Navigation elements based on Auth role -->
                    <?php if (isset($_SESSION["student_id"])): ?>
                        <li><a href="student_dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie"></i> My Dashboard</a></li>
                        <li><a href="logout.php" class="nav-link"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                    <?php elseif (isset($_SESSION["admin_loggedin"]) && $_SESSION["admin_loggedin"] === true): ?>
                        <li><a href="admin_dashboard.php" class="nav-link"><i class="fa-solid fa-shield-halved"></i> Admin Panel</a></li>
                        <li><a href="logout.php" class="nav-link"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php" class="nav-link"><i class="fa-solid fa-graduation-cap"></i> Student Login</a></li>
                        <li><a href="admin_login.php" class="nav-link"><i class="fa-solid fa-lock"></i> Admin Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content: Found Items Gallery -->
    <main class="main-content">
        
        <!-- Section Header -->
        <div class="section-header">
            <h1 class="section-title">Found Property Directory</h1>
            <p class="section-subtitle">Browse items found across campus grounds or use search parameters to locate a listing</p>
        </div>

        <!-- Search Card Wrapper -->
        <div class="search-card">
            <!-- Search Form using GET method to enable sharing search results via URL -->
            <form method="GET" action="found_items.php" class="search-form">
                
                <!-- Keyword input -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="search" class="form-label" style="margin-bottom: 0.25rem;">Search Keyword</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Search by name, location, etc..." value="<?php echo htmlspecialchars($search_query); ?>">
                </div>

                <!-- Submit and Clear buttons -->
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    <?php if ($search_query !== ""): ?>
                        <a href="found_items.php" class="btn btn-outline"><i class="fa-solid fa-rotate-left"></i> Clear</a>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <!-- Found Items Grid Layout -->
        <div class="card-grid fade-in">
            
            <?php 
            // Check if any matching entries are returned
            if ($result && mysqli_num_rows($result) > 0): 
                // Loop through and display each row inside a card template
                while ($row = mysqli_fetch_assoc($result)): 
            ?>
                <!-- Individual Found Item Card -->
                <article class="item-card">
                    
                    <!-- EXPLANATION OF DISPLAYING IMAGES -->
                    <div class="item-img-container">
                        <?php if (!empty($row["image"]) && file_exists("uploads/" . $row["image"])): ?>
                            <img src="uploads/<?php echo htmlspecialchars($row["image"]); ?>" class="item-img" alt="<?php echo htmlspecialchars($row["item_name"]); ?>">
                        <?php else: ?>
                            <!-- Fallback display icon if image is missing -->
                            <div class="item-no-img"><i class="fa-solid fa-box-archive" style="font-size: 2.5rem; color: var(--text-muted);"></i></div>
                        <?php endif; ?>
                    </div>

                    <!-- Card details section -->
                    <div class="item-card-body">
                        <div class="item-card-header">
                            <h3 class="item-title"><?php echo htmlspecialchars($row["item_name"]); ?></h3>
                            
                            <!-- Display dynamic status badge -->
                            <?php if (strtolower($row["status"]) === "available"): ?>
                                <span class="badge badge-available">Available</span>
                            <?php else: ?>
                                <span class="badge badge-returned">Returned</span>
                            <?php endif; ?>
                        </div>

                        <!-- Category Pill -->
                        <span class="item-category"><?php echo htmlspecialchars($row["category"]); ?></span>
                        
                        <!-- Description text -->
                        <p class="item-desc"><?php echo htmlspecialchars($row["description"]); ?></p>
                        
                        <!-- Card Metadata -->
                        <ul class="item-meta-list">
                            <li class="item-meta-item">
                                <span class="item-meta-label"><i class="fa-solid fa-location-dot"></i> Location:</span>
                                <span><?php echo htmlspecialchars($row["location"]); ?></span>
                            </li>
                            <li class="item-meta-item">
                                <span class="item-meta-label"><i class="fa-solid fa-calendar-days"></i> Date Found:</span>
                                <span><?php echo htmlspecialchars(date("d M Y", strtotime($row["date_found"]))); ?></span>
                            </li>
                        </ul>
                        
                        <!-- Contact Admin to Claim Button (Always visible on public directory) -->
                        <div style="margin-top: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 1rem; text-align: center;">
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0 0 0.75rem 0; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                <i class="fa-solid fa-phone" style="color: var(--primary-color);"></i> Helpline: <strong>+91 98765 43210</strong>
                            </p>
                            <a href="mailto:admin@gmail.com?subject=Inquiry: Found Item - <?php echo urlencode($row["item_name"]); ?> (ID: <?php echo $row["id"]; ?>)" class="btn btn-outline btn-sm" style="width: 100%; display: flex; justify-content: center; align-items: center; gap: 0.5rem; text-decoration: none;">
                                <i class="fa-solid fa-envelope"></i> Email Admin to Claim
                            </a>
                        </div>
                    </div>

                </article>
            <?php 
                endwhile; 
            else: 
            ?>
                <!-- Feedback if directory is completely empty or search returned zero results -->
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background-color: var(--card-bg); border-radius: var(--border-radius); border: 1px dashed var(--border-color);">
                    <div style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-muted);"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">No Found Items Found</h3>
                    <p style="color: var(--text-muted);">We couldn't find any listings matching your search parameters.</p>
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
