<?php
// Start the session
session_start();

// Unset specific session variables (Student & Admin)
if (isset($_SESSION["student_id"])) {
    unset($_SESSION["student_id"]);
    unset($_SESSION["student_name"]);
    unset($_SESSION["student_email"]);
}

if (isset($_SESSION["admin_loggedin"])) {
    unset($_SESSION["admin_loggedin"]);
    unset($_SESSION["admin_email"]);
}

// Destroy all data registered to the session completely
session_unset();
session_destroy();

// Redirect back to the homepage after successful logout
header("Location: index.php");
exit();
?>
