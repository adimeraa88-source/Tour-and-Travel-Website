<?php
include 'Database.php';

// create uploads folder if not exists
if (!file_exists("uploads")) {
    mkdir("uploads", 0777, true);
}

/* =========================
   ADD HOME CARD
========================= */
if (isset($_POST['add_card'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];

    // MAIN IMAGE
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $image);

    // SAFE INSERT USING PREPARED STATEMENT
    $stmt = $conn->prepare("
        INSERT INTO home_content (title, description, image, price)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $title, $description, $image, $price);

    if ($stmt->execute()) {
        echo "Home Card added successfully!";
    } else {
        die("Error: " . $stmt->error);
    }
}


/* =========================
   ADD DETAIL (MULTI IMAGE)
========================= */
if (isset($_POST['add_detail'])) {

    $home_id = $_POST['home_id'];
    $description = $_POST['detail_description'];

    $image = $_FILES['detail_image']['name'];
    $tmp = $_FILES['detail_image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $image);

    $sql = "INSERT INTO details (home_id, description, image)
            VALUES ('$home_id', '$description', '$image')";

    if ($conn->query($sql)) {
        echo "Detail added successfully!";
    } else {
        die("Error: " . $conn->error);
    }
}


/* =========================
   ADD SLIDER
========================= */
if (isset($_POST['add_slider'])) {

    $title = $_POST['slider_title'];

    $image = $_FILES['slider_image']['name'];
    $tmp = $_FILES['slider_image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $image);

    $sql = "INSERT INTO slider (title, image)
            VALUES ('$title', '$image')";

    if ($conn->query($sql)) {
        echo "Slider added successfully!";
    } else {
        die("Error: " . $conn->error);
    }
}
?>