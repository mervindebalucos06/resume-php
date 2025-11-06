<?php
session_start();
if (!isset($_SESSION["loggedin"])) {
    header("Location: login.php");
    exit;
}

include("db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile"])) {
    $target_dir = "uploads/";
    $file_name = basename($_FILES["profile"]["name"]);
    $target_file = $target_dir . $file_name;

    // Only allow image uploads
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ["jpg", "jpeg", "png", "gif"];

    if (in_array($file_type, $allowed_types)) {
        if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
            pg_query_params($conn, "UPDATE resume SET profile_img=$1 WHERE id=1", [$file_name]);
            echo "<p>Profile picture uploaded successfully!</p>";
            echo "<a href='dashboard.php'>Back to Dashboard</a>";
        } else {
            echo "<p>Error uploading file.</p>";
        }
    } else {
        echo "<p>Only image files (JPG, JPEG, PNG, GIF) are allowed.</p>";
    }
}
?>
