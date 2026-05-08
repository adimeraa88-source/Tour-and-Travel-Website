<?php
include 'Database.php';

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = (int) $_GET['id'];

// get image first
$result = $conn->query("SELECT image FROM home_content WHERE id=$id");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $imagePath = "uploads/" . $row['image'];

    // delete image file if exists
    if (!empty($row['image']) && file_exists($imagePath)) {
        unlink($imagePath);
    }

    // delete record
    $conn->query("DELETE FROM home_content WHERE id=$id");
}

// redirect back
header("Location: Admin.php");
exit;
?>