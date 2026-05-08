<?php
include "Database.php";

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // optional: delete file from folder too
    $img = mysqli_query($conn, "SELECT image FROM hotel_images WHERE id=$id");
    $row = mysqli_fetch_assoc($img);

    if ($row) {
        unlink("uploads/" . $row['image']);
    }

    mysqli_query($conn, "DELETE FROM hotel_images WHERE id=$id");

    header("Location: Admin.php");
}
?>