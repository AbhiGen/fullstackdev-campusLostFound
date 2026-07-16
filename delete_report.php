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

// Verify that report ID is provided in GET parameter
if (isset($_GET["id"])) {
    $report_id = intval($_GET["id"]);

    // Security Check: Verify that the report belongs to this logged-in student before deleting
    $check_query = "SELECT id FROM lost_items WHERE id = ? AND student_id = ?";
    $stmt = mysqli_prepare($conn, $check_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $report_id, $student_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        // If row is found, proceed to delete
        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_close($stmt);
            
            // Delete query
            $delete_query = "DELETE FROM lost_items WHERE id = ? AND student_id = ?";
            $stmt = mysqli_prepare($conn, $delete_query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ii", $report_id, $student_id);
                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);
                    header("Location: view_reports.php?delete_success=1");
                    exit();
                } else {
                    echo "<script>alert('Failed to delete report.'); window.location.href='view_reports.php';</script>";
                    exit();
                }
            }
        } else {
            mysqli_stmt_close($stmt);
            echo "<script>alert('Report not found or access denied.'); window.location.href='view_reports.php';</script>";
            exit();
        }
    }
} else {
    header("Location: view_reports.php");
    exit();
}

mysqli_close($conn);
?>
