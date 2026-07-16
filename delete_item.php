<?php
// Start session
session_start();

// Include database connection
include("db.php");

// Security Check: Restrict access to authenticated administrators only
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    // If not authenticated, redirect to admin login page
    header("Location: admin_login.php");
    exit();
}

// Check if Item ID parameter is provided in the URL
if (isset($_GET["id"])) {
    $item_id = intval($_GET["id"]);

    // Fetch item details first to retrieve the filename for physical file deletion
    $select_query = "SELECT image FROM found_items WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $image_filename = $row["image"];
            
            // Delete the physical image file from server uploads/ directory
            if (!empty($image_filename) && file_exists("uploads/" . $image_filename)) {
                unlink("uploads/" . $image_filename);
            }
        }
        mysqli_stmt_close($stmt);
    }

    // EXPLANATION OF DELETE QUERY
    // Deletes the row mapping the item ID from the database using a secure prepared statement.
    $delete_query = "DELETE FROM found_items WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        
        // Execute delete statement
        if (mysqli_stmt_execute($stmt)) {
            // Delete successful. Redirect to administrative table view
            header("Location: edit_item.php?delete_success=1");
            exit();
        } else {
            echo "<script>alert('Failed to delete item listing from database.'); window.location.href='edit_item.php';</script>";
            exit();
        }
        mysqli_stmt_close($stmt);
    }
} else {
    // Redirect if no item ID is provided
    header("Location: edit_item.php");
    exit();
}
?>
