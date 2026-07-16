<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Security Check: Restrict access to authenticated administrators only
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    // If not authenticated as admin, redirect to admin login page
    header("Location: admin_login.php");
    exit();
}


// Initialize notification variables
$error_message = "";
$success_message = "";

// Check whether the form was submitted via the Add Item button
if (isset($_POST["add_item"])) {
    // Retrieve text inputs and trim spacing
    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $date_found = $_POST["date_found"];
    
    // Default status value
    $status = "Available";

    // Validation: Verify all text fields are populated
    if (empty($item_name) || empty($category) || empty($description) || empty($location) || empty($date_found)) {
        $error_message = "All fields are required.";
    } 
    // Validation: Verify that an image was selected and uploaded without errors
    elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
        $error_message = "Please select an image file to upload.";
    } 
    else {
        // EXPLANATION OF IMAGE UPLOAD DATA RETRIEVAL
        $original_filename = $_FILES["image"]["name"];
        $temp_filepath = $_FILES["image"]["tmp_name"];
        
        // Extract the file extension to validate format constraints
        $file_extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
        
        // Define accepted formats (jpg, jpeg, png)
        $allowed_extensions = array("jpg", "jpeg", "png");

        // Security Validation: Reject formats not specified in the accepted list
        if (!in_array($file_extension, $allowed_extensions)) {
            $error_message = "Invalid file type. Only JPG, JPEG, and PNG images are allowed.";
        } else {
            // SECURITY PREVENT DUPLICATES: Rename file utilizing unique epoch time stamp
            $new_filename = time() . "_" . basename($original_filename);
            
            // EXPLANATION OF UPLOADS DIRECTORY
            $target_directory = "uploads/";
            $destination_path = $target_directory . $new_filename;

            // EXPLANATION OF move_uploaded_file()
            if (move_uploaded_file($temp_filepath, $destination_path)) {
                
                // Write record details to database using secure prepared statements
                $query = "INSERT INTO found_items (item_name, category, description, location, date_found, image, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $query);

                if ($stmt) {
                    // Bind parameters: 7 string arguments ("sssssss")
                    mysqli_stmt_bind_param($stmt, "sssssss", $item_name, $category, $description, $location, $date_found, $new_filename, $status);
                    
                    // Execute statement and check for success
                    if (mysqli_stmt_execute($stmt)) {
                        $success_message = "Found item added and listed successfully!";
                        
                        // Clear form input memory on success
                        $item_name = $category = $description = $location = $date_found = "";
                    } else {
                        $error_message = "Failed to write record to database. Please try again.";
                    }
                    // Close statement
                    mysqli_stmt_close($stmt);
                } else {
                    $error_message = "Database prepared statement failed.";
                }
            } else {
                $error_message = "Failed to upload and save image. Check uploads folder permissions.";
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
    <title>Add Found Item - Admin</title>
    
    <!-- Import Font Awesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Link to global stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <header class="navbar">
        <div class="nav-container">
            <a href="admin_dashboard.php" class="nav-logo">
                <i class="fa-solid fa-shield-halved"></i> Admin Dashboard
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="admin_dashboard.php" class="nav-link"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                    <li><a href="add_item.php" class="nav-link active"><i class="fa-solid fa-plus"></i> Add Item</a></li>
                    <li><a href="edit_item.php" class="nav-link"><i class="fa-solid fa-pen-to-square"></i> Manage Items</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Public Directory</a></li>
                    <li><a href="logout.php" class="nav-link"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Add Item Layout Wrapper -->
    <main class="form-container">
        <div class="form-card fade-in">
            
            <!-- Header elements -->
            <div class="form-header">
                <h2 class="form-title">Add Newly Found Item</h2>
                <p class="form-subtitle">Record details of property recovered on campus</p>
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
            <?php endif; ?>

            <!-- Form: Requires enctype="multipart/form-data" for file handling -->
            <form method="POST" enctype="multipart/form-data">
                
                <!-- Item Name field -->
                <div class="form-group">
                    <label for="item_name" class="form-label">Item Name / Title</label>
                    <input type="text" name="item_name" id="item_name" class="form-control" placeholder="E.g., Leather Wallet, iPhone 13" required value="<?php echo isset($item_name) ? htmlspecialchars($item_name) : ''; ?>">
                </div>

                <!-- Category field -->
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <option value="Electronics" <?php echo (isset($category) && $category == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                        <option value="Books & Stationery" <?php echo (isset($category) && $category == 'Books & Stationery') ? 'selected' : ''; ?>>Books & Stationery</option>
                        <option value="Wallets & Keys" <?php echo (isset($category) && $category == 'Wallets & Keys') ? 'selected' : ''; ?>>Wallets & Keys</option>
                        <option value="Clothing & Accessories" <?php echo (isset($category) && $category == 'Clothing & Accessories') ? 'selected' : ''; ?>>Clothing & Accessories</option>
                        <option value="Others" <?php echo (isset($category) && $category == 'Others') ? 'selected' : ''; ?>>Others</option>
                    </select>
                </div>

                <!-- Location Found field -->
                <div class="form-group">
                    <label for="location" class="form-label">Location Found</label>
                    <input type="text" name="location" id="location" class="form-control" placeholder="E.g., Library Block B, Seminar Hall" required value="<?php echo isset($location) ? htmlspecialchars($location) : ''; ?>">
                </div>

                <!-- Date Found field -->
                <div class="form-group">
                    <label for="date_found" class="form-label">Date Found</label>
                    <input type="date" name="date_found" id="date_found" class="form-control" required value="<?php echo isset($date_found) ? htmlspecialchars($date_found) : ''; ?>">
                </div>

                <!-- File/Image Upload field -->
                <div class="form-group">
                    <label for="image" class="form-label">Item Image (JPG, JPEG, PNG)</label>
                    <input type="file" name="image" id="image" class="form-control" accept=".jpg, .jpeg, .png" required>
                </div>

                <!-- Description field -->
                <div class="form-group">
                    <label for="description" class="form-label">Detailed Description</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Provide distinct characteristics like color, brand, or unique markings..." required><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                </div>

                <!-- Action Button Group -->
                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" name="add_item" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;"><i class="fa-solid fa-plus"></i> Submit Item Record</button>
                    <a href="admin_dashboard.php" class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-house"></i> Back to Dashboard</a>
                </div>

            </form>

        </div>
    </main>

    <!-- Footer Section -->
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
