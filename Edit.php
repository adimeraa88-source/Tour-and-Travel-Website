<?php
include 'Database.php';

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = (int) $_GET['id'];

$result = $conn->query("SELECT * FROM home_content WHERE id=$id");

if (!$result || $result->num_rows == 0) {
    die("Data not found");
}

$row = $result->fetch_assoc();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

<h2>Edit Home Card</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <!-- TITLE -->
    <label>Title</label>
    <input type="text" name="title" value="<?php echo $row['title']; ?>" class="form-control mb-2">

    <!-- PRICE -->
    <label>Price</label>
    <input type="text" name="price" value="<?php echo $row['price']; ?>" class="form-control mb-2">

    <!-- DESCRIPTION -->
    <label>Description</label>
    <textarea name="description" class="form-control mb-2"><?php echo $row['description']; ?></textarea>

    <!-- IMAGE -->
    <label>Current Image</label><br>
    <img src="uploads/<?php echo $row['image']; ?>" width="120"><br><br>

    <label>Change Image</label>
    <input type="file" name="image" class="form-control mb-2">

    <button class="btn btn-success">Update</button>

</form>

</div>
