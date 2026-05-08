<?php
include 'Database.php';

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = (int) $_GET['id'];

// get image first
$result = $conn->query("SELECT image FROM details WHERE id=$id");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // delete image file
    if (file_exists("uploads/" . $row['image'])) {
        unlink("uploads/" . $row['image']);
    }

    // delete record
    $conn->query("DELETE FROM details WHERE id=$id");
}

header("Location: Admin.php");
exit;
?>