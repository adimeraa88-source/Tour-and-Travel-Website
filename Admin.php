<?php include 'Database.php'; 
include 'header.php';?>


<?php
if (isset($_POST['save_about_image'])) {

    $title = $_POST['title'];

    if (!empty($_FILES['image']['name'])) {

        $img = time() . "_" . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp, "uploads/" . $img);

        $stmt = $conn->prepare("
            INSERT INTO about_gallery (image, title)
            VALUES (?, ?)
        ");

        $stmt->bind_param("ss", $img, $title);

        if ($stmt->execute()) {
            echo "<script>alert('Image uploaded successfully');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>

<html>
 <link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<body>
<div class="container mt-4">


<div class="d-flex justify-content-between align-items-center mb-3">

    <h2 class="text-center flex-grow-1">Admin Panel</h2>


<a href="Add_package.php" class="btn btn-primary fw-bold me-2">
    + Add New Package
</a>

<a href="manage_booking.php" class="btn btn-danger fw-bold">
    Manage Booking
</a>


</div>

<div class="row">

    <!-- ADD HOME CARD -->
    <div class="col-md-4 mb-3">
        <div class="card shadow p-3">
            <h5>Add Home Card</h5>

            <form action="Admin_insert.php" method="POST" enctype="multipart/form-data">

                <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>

                <input type="text" name="price" class="form-control mb-2" placeholder="Price" required>

                <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>

                <label>Package Image</label>
                <input type="file" name="image" class="form-control mb-2" required>

                <button name="add_card" class="btn btn-primary w-100">Add Card</button>

            </form>
        </div>
    </div>

    <!-- ADD DETAIL IMAGE -->
    <div class="col-md-4 mb-3">
        <div class="card shadow p-3">
            <h5>Add Detail Image</h5>

            <form action="Admin_insert.php" method="POST" enctype="multipart/form-data">

                <input type="number" name="home_id" class="form-control mb-2" placeholder="Home ID" required>

                <textarea name="detail_description" class="form-control mb-2" placeholder="Description"></textarea>

                <input type="file" name="detail_image" class="form-control mb-2" required>

                <button name="add_detail" class="btn btn-warning w-100">Add Detail</button>

            </form>
        </div>
    </div>

    <!-- ADD SLIDER -->
    <div class="col-md-4 mb-3">
        <div class="card shadow p-3">
            <h5>Add Slider Image</h5>

            <form action="Admin_insert.php" method="POST" enctype="multipart/form-data">

                <input type="text" name="slider_title" class="form-control mb-2" placeholder="Slider Title" required>

                <input type="file" name="slider_image" class="form-control mb-2" required>

                <button name="add_slider" class="btn btn-success w-100">Add Slider</button>

            </form>
        </div>
    </div>

</div>

<hr>

<!-- ================= ABOUT GALLERY FORM ================= -->
<div class="col-md-4">
    <div class="card shadow">

        <div class="card-header bg-dark text-white text-center">
            About Gallery Upload
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <!-- Title -->
                <input class="form-control mb-2" 
                       type="text" 
                       name="title" 
                       placeholder="Image Title (optional)">

                <!-- Image -->
                <input class="form-control mb-2" 
                       type="file" 
                       name="image" 
                       accept="image/*"
                       required>

                <!-- Submit -->
                <button type="submit"
                        class="btn btn-dark w-100"
                        name="save_about_image">
                    Upload Image
                </button>

            </form>

        </div>
    </div>
</div>
<!-- ================= HOME CARDS ================= -->

<h3 class="text-center">Manage Home Cards</h3>

<div class="row">

<?php
$result = $conn->query("SELECT * FROM home_content");

while($row = $result->fetch_assoc()) {
?>

<div class="col-md-4 mb-4">

    <div class="card shadow">

        <img 
            src="uploads/<?php echo $row['image']; ?>" 
            class="card-img-top"
            style="height:220px; object-fit:cover;"
        >

        <div class="card-body text-center">

            <!-- ONLY TITLE -->
            <h5><?php echo $row['title']; ?></h5>

            <div class="d-flex justify-content-center gap-2">

                <a href="Delete.php?id=<?php echo $row['id']; ?>" 
                   onclick="return confirm('Delete this item?')"
                   class="btn btn-danger btn-sm">
                   Delete
                </a>

                <a href="Edit.php?id=<?php echo $row['id']; ?>" 
                   class="btn btn-primary btn-sm">
                   Edit
                </a>

            </div>

        </div>

    </div>

</div>

<?php } ?>

</div>
<!-- ================= DETAIL IMAGES ================= -->
<h3 class="text-center">Manage Detail Images</h3>

<div class="row">

<?php
$result = $conn->query("SELECT * FROM details");

while($drow = $result->fetch_assoc()) {
?>

<div class="col-md-3 mb-4">

    <div class="card shadow">

        <!-- ONLY IMAGE (clean hotel-style view) -->
         
        <img src="uploads/<?php echo $drow['image']; ?>" 
             class="card-img-top" 
             style="height:220px; object-fit:cover;">

        <div class="card-body text-center">

            <div class="d-flex justify-content-center gap-2">

                <a href="detail_delete.php?id=<?php echo $drow['id']; ?>" 
                   onclick="return confirm('Delete this image?')"
                   class="btn btn-danger btn-sm">
                   Delete
                </a>

                <a href="detail_edit.php?id=<?php echo $drow['id']; ?>" 
                   class="btn btn-primary btn-sm">
                   Edit
                </a>

            </div>

        </div>

    </div>

</div>

<?php } ?>

</div>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>