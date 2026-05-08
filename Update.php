<?php
include 'Database.php';

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];

// check image upload
if (!empty($_FILES['image']['name'])) {

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $image);

    // get old image
    $old = $conn->query("SELECT image FROM home_content WHERE id=$id")->fetch_assoc();

    if ($old && file_exists("uploads/" . $old['image'])) {
        unlink("uploads/" . $old['image']);
    }

    $conn->query("UPDATE home_content 
        SET title='$title',
            description='$description',
            image='$image',
            price='$price'
        WHERE id=$id");

} else {

    $conn->query("UPDATE home_content 
        SET title='$title',
            description='$description',
            price='$price'
        WHERE id=$id");
}

header("Location: Admin.php");
exit;
?>