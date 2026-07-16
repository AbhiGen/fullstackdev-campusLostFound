<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Security Check: Restrict access to authenticated administrators only
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    // Redirect to admin login page if not logged in
    header("Location: admin_login.php");
    exit();
}

// Initialize notification variables
$error_message = "";
$success_message = "";

// QUICK ACTION HANDLER: Mark an item as Returned directly
if (isset($_GET["action"]) && $_GET["action"] === "returned" && isset($_GET["id"])) {
    $item_id = intval($_GET["id"]);
    
    // EXPLANATION OF UPDATE QUERY - STATUS UPDATE
    $status_query = "UPDATE found_items SET status = 'Returned' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $status_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Item status updated to 'Returned' successfully!";
        } else {
            $error_message = "Failed to update item status.";
        }
        mysqli_stmt_close($stmt);
    }
}

// Check if a specific Item ID is provided in GET parameter to render the EDIT form
$edit_mode = false;
$item = null;

if (isset($_GET["id"]) && !isset($_GET["action"])) {
    $edit_mode = true;
    $item_id = intval($_GET["id"]);

    // Fetch current details of the item
    $select_query = "SELECT * FROM found_items WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $item = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
    }

    if (!$item) {
        $error_message = "Item not found.";
        $edit_mode = false; // Fall back to listing table view
    }
}

// FORM SUBMISSION HANDLER: Update Item details
if (isset($_POST["update_item"]) && $edit_mode) {
    $item_id = intval($_POST["item_id"]);
    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $location = trim($_POST["location"]);
    $date_found = $_POST["date_found"];
    $status = $_POST["status"];

    // Validation: Verify fields are populated
    if (empty($item_name) || empty($category) || empty($description) || empty($location) || empty($date_found) || empty($status)) {
        $error_message = "All fields are required.";
    } else {
        $image_updated = false;
        $new_filename = "";

        // Check if a new image was uploaded
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $original_filename = $_FILES["image"]["name"];
            $temp_filepath = $_FILES["image"]["tmp_name"];
            $file_extension = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png");

            if (!in_array($file_extension, $allowed_extensions)) {
                $error_message = "Invalid file type. Only JPG, JPEG, and PNG images are allowed.";
            } else {
                $new_filename = time() . "_" . basename($original_filename);
                $target_directory = "uploads/";
                $destination_path = $target_directory . $new_filename;

                if (move_uploaded_file($temp_filepath, $destination_path)) {
                    $image_updated = true;
                    
                    // Remove old image file from server to clear space
                    if (!empty($item["image"]) && file_exists("uploads/" . $item["image"])) {
                        unlink("uploads/" . $item["image"]);
                    }
                } else {
                    $error_message = "Failed to upload new image file.";
                }
            }
        }

        // If no errors occurred, execute prepared UPDATE query
        if (empty($error_message)) {
            if ($image_updated) {
                // UPDATE query including image file column
                $update_query = "UPDATE found_items SET item_name = ?, category = ?, description = ?, location = ?, date_found = ?, status = ?, image = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $update_query);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "sssssssi", $item_name, $category, $description, $location, $date_found, $status, $new_filename, $item_id);
                }
            } else {
                // UPDATE query excluding image file column (retains current image)
                $update_query = "UPDATE found_items SET item_name = ?, category = ?, description = ?, location = ?, date_found = ?, status = ? WHERE id = ?";
                $stmt = mysqli_prepare($conn, $update_query);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssssssi", $item_name, $category, $description, $location, $date_found, $status, $item_id);
                }
            }

            if ($stmt) {
                if (mysqli_stmt_execute($stmt)) {
                    // Update successful. Redirect to refresh data
                    header("Location: edit_item.php?update_success=1");
                    exit();
                } else {
                    $error_message = "Failed to update database record.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Check for redirect success messages
if (isset($_GET["update_success"])) {
    $success_message = "Item details updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $edit_mode ? 'Edit Found Item' : 'Manage Found Items'; ?> - Admin</title>
    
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
                    <li><a href="add_item.php" class="nav-link"><i class="fa-solid fa-plus"></i> Add Item</a></li>
                    <li><a href="edit_item.php" class="nav-link active"><i class="fa-solid fa-pen-to-square"></i> Manage Items</a></li>
                    <li><a href="found_items.php" class="nav-link"><i class="fa-solid fa-list"></i> Public Directory</a></li>
                    <li><a href="logout.php" class="nav-link"><i class="fa-solid fa-door-open"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Workspace Container -->
    <main class="main-content">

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

        <?php if ($edit_mode): ?>
            
            <!-- VIEW A: EDIT FORM CARD -->
            <div class="form-container" style="margin: 2rem auto;">
                <div class="form-card fade-in">
                    <div class="form-header">
                        <h2 class="form-title">Edit Item Details</h2>
                        <p class="form-subtitle">Update found property listing information</p>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <!-- Hidden input storing Item ID -->
                        <input type="hidden" name="item_id" value="<?php echo $item["id"]; ?>">

                        <!-- Item Name input -->
                        <div class="form-group">
                            <label for="item_name" class="form-label">Item Name / Title</label>
                            <input type="text" name="item_name" id="item_name" class="form-control" required value="<?php echo htmlspecialchars($item["item_name"]); ?>">
                        </div>

                        <!-- Category selection -->
                        <div class="form-group">
                            <label for="category" class="form-label">Category</label>
                            <select name="category" id="category" class="form-control" required>
                                <option value="Electronics" <?php echo ($item["category"] == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                                <option value="Books & Stationery" <?php echo ($item["category"] == 'Books & Stationery') ? 'selected' : ''; ?>>Books & Stationery</option>
                                <option value="Wallets & Keys" <?php echo ($item["category"] == 'Wallets & Keys') ? 'selected' : ''; ?>>Wallets & Keys</option>
                                <option value="Clothing & Accessories" <?php echo ($item["category"] == 'Clothing & Accessories') ? 'selected' : ''; ?>>Clothing & Accessories</option>
                                <option value="Others" <?php echo ($item["category"] == 'Others') ? 'selected' : ''; ?>>Others</option>
                            </select>
                        </div>

                        <!-- Location Found input -->
                        <div class="form-group">
                            <label for="location" class="form-label">Location Found</label>
                            <input type="text" name="location" id="location" class="form-control" required value="<?php echo htmlspecialchars($item["location"]); ?>">
                        </div>

                        <!-- Date Found input -->
                        <div class="form-group">
                            <label for="date_found" class="form-label">Date Found</label>
                            <input type="date" name="date_found" id="date_found" class="form-control" required value="<?php echo htmlspecialchars($item["date_found"]); ?>">
                        </div>

                        <!-- Status Selection -->
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="Available" <?php echo ($item["status"] == 'Available') ? 'selected' : ''; ?>>Available</option>
                                <option value="Returned" <?php echo ($item["status"] == 'Returned') ? 'selected' : ''; ?>>Returned</option>
                            </select>
                        </div>

                        <!-- Image File input (Optional) -->
                        <div class="form-group">
                            <label for="image" class="form-label">Update Image (Leave blank to keep existing)</label>
                            <input type="file" name="image" id="image" class="form-control" accept=".jpg, .jpeg, .png">
                            <?php if (!empty($item["image"])): ?>
                                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">Current Image: <code><?php echo htmlspecialchars($item["image"]); ?></code></p>
                            <?php endif; ?>
                        </div>

                        <!-- Description input -->
                        <div class="form-group">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($item["description"]); ?></textarea>
                        </div>

                        <!-- Actions -->
                        <div class="form-group" style="margin-top: 2rem;">
                            <button type="submit" name="update_item" class="btn btn-primary" style="width: 100%; margin-bottom: 0.75rem;"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
                            <a href="edit_item.php" class="btn btn-outline" style="width: 100%;"><i class="fa-solid fa-xmark"></i> Cancel</a>
                        </div>

                    </form>
                </div>
            </div>

        <?php else: ?>

            <!-- VIEW B: PROFESSIONAL MANAGEMENT TABLE -->
            <div class="section-header">
                <h1 class="section-title"><i class="fa-solid fa-list-check"></i> Manage Listed Found Items</h1>
                <p class="section-subtitle">Admin controls for modifying listings, updating status tags, or deleting entries</p>
            </div>

            <div class="admin-table-container fade-in">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Date Found</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch all listings to populate the table
                        $query = "SELECT * FROM found_items ORDER BY id DESC";
                        $table_result = mysqli_query($conn, $query);

                        if ($table_result && mysqli_num_rows($table_result) > 0):
                            while ($row = mysqli_fetch_assoc($table_result)):
                        ?>
                            <tr>
                                <!-- Image Thumbnail -->
                                <td>
                                    <?php if (!empty($row["image"]) && file_exists("uploads/" . $row["image"])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($row["image"]); ?>" class="admin-table-img" alt="Item Thumbnail">
                                    <?php else: ?>
                                        <div style="width: 50px; height: 50px; background-color: #e5e7eb; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="fa-solid fa-box-open" style="color: var(--text-muted);"></i></div>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Text detail columns -->
                                <td><strong><?php echo htmlspecialchars($row["item_name"]); ?></strong></td>
                                <td><span class="item-category" style="margin: 0;"><?php echo htmlspecialchars($row["category"]); ?></span></td>
                                <td><?php echo htmlspecialchars($row["location"]); ?></td>
                                <td><?php echo htmlspecialchars(date("d M Y", strtotime($row["date_found"]))); ?></td>
                                
                                <!-- Status Column -->
                                <td>
                                    <?php if (strtolower($row["status"]) === "available"): ?>
                                        <span class="badge badge-available">Available</span>
                                    <?php else: ?>
                                        <span class="badge badge-returned">Returned</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Action Buttons -->
                                <td>
                                    <div class="table-actions">
                                        <!-- Edit button link -->
                                        <a href="edit_item.php?id=<?php echo $row["id"]; ?>" class="btn btn-outline btn-sm"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                        
                                        <!-- Mark Returned option (displays only if currently Available) -->
                                        <?php if (strtolower($row["status"]) === "available"): ?>
                                            <a href="edit_item.php?action=returned&id=<?php echo $row["id"]; ?>" class="btn btn-secondary btn-sm" onclick="return confirm('Mark this item as Returned to Owner?');"><i class="fa-solid fa-circle-check"></i> Mark Returned</a>
                                        <?php endif; ?>

                                        <!-- Delete button link (CONFIRMATION BEFORE DELETE) -->
                                        <a href="delete_item.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this listing permanently? This action cannot be undone.');"><i class="fa-solid fa-trash-can"></i> Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-muted);"><i class="fa-solid fa-box-open" style="font-size: 2.5rem; margin-bottom: 1rem; display: block;"></i> No found items listed in the database directory.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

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
