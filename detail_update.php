<?php
include 'Database.php';

$id = $_POST['id'];
$description = $_POST['description'];

if (!empty($_FILES['image']['name'])) {

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $image);

    $conn->query("UPDATE details 
                  SET description='$description', image='$image'
                  WHERE id=$id");

} else {

    $conn->query("UPDATE details 
                  SET description='$description'
                  WHERE id=$id");
}

header("Location: admin.php");
?>