<?php
include "Database.php";
include "header.php";


/* ================= PACKAGE ================= */
if (isset($_POST['save_package'])) {

    $title = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
  
    $day = $_POST['duration'];

    $stmt = $conn->prepare("
        INSERT INTO packages (title, price, description, day)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $title, $price, $description,  $day);
    $stmt->execute();

    echo "<script>alert('Package Added Successfully');</script>";
}


/* ================= HOTEL INFO ================= */
if (isset($_POST['save_hotel_info'])) {

    $package_id = $_POST['package_id'];
    $hotel_title = $_POST['hotel_title'];
    $desc = $_POST['hotel_description'];

    $img = time() . "_" . $_FILES['hotel_image']['name'];
    move_uploaded_file($_FILES['hotel_image']['tmp_name'], "uploads/" . $img);

    $conn->query("
        INSERT INTO package_hotels (package_id, hotel_name, hotel_description, hotel_image)
        VALUES ('$package_id', '$hotel_title', '$desc', '$img')
    ");

    echo "<script>alert('Hotel Info Saved');</script>";
}


/* ================= HOTEL IMAGES ================= */
if (isset($_POST['save_hotel_images'])) {

    $hotel_id = $_POST['hotel_id'];

    foreach ($_FILES['hotel_images']['name'] as $key => $name) {

        $tmp = $_FILES['hotel_images']['tmp_name'][$key];
        $new = time() . "_" . $key . "_" . $name;

        move_uploaded_file($tmp, "uploads/" . $new);

        $conn->query("
            INSERT INTO hotel_images (hotel_id, image)
            VALUES ('$hotel_id', '$new')
        ");
    }

    echo "<script>alert('Hotel Images Saved');</script>";
}


/* ================= PACKAGE IMAGES (RESTORED) ================= */
if (isset($_POST['save_images'])) {

    $package_id = $_POST['package_id'];

    foreach ($_FILES['images']['name'] as $key => $name) {

        $tmp = $_FILES['images']['tmp_name'][$key];
        $new = time() . "_" . $key . "_" . $name;

        move_uploaded_file($tmp, "uploads/" . $new);

        $stmt = $conn->prepare("
            INSERT INTO package_images (package_id, image)
            VALUES (?, ?)
        ");

        $stmt->bind_param("is", $package_id, $new);
        $stmt->execute();
    }

    echo "<script>alert('Package Images Added');</script>";
}
?>
<div class="container mt-4">

    <div class="d-flex justify-content-end mb-3 pe-3">

        <a href="Admin.php" class="btn btn-secondary fw-bold">
            Back
        </a>

    </div>

</div>

<h2 class="text-center">Admin Panel</h2>

<div class="container py-4">
<div class="row g-4">

<!-- ================= PACKAGE FORM ================= -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-header bg-primary text-white text-center">Package Form</div>

<div class="card-body">
<form method="POST">

<input class="form-control mb-2" name="name" placeholder="Package Name" required>
<input class="form-control mb-2" name="price" placeholder="Price" required>
<textarea class="form-control mb-2" name="description" placeholder="discription"></textarea>


<select class="form-select mb-2" name="duration">
    <option>1 Day</option>
    <option>2 Days</option>
    <option>3 Days</option>
</select>

<button class="btn btn-primary w-100" name="save_package">
Save Package
</button>

</form>
</div>
</div>
</div>


<!-- ================= HOTEL INFO ================= -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-header bg-success text-white text-center">Hotel Info</div>

<div class="card-body">
<form method="POST" enctype="multipart/form-data">

<select class="form-select mb-2" name="package_id" required>
<option>Select Package</option>
<?php
$res = mysqli_query($conn, "SELECT id,title FROM packages");
while($row = mysqli_fetch_assoc($res)){
echo "<option value='{$row['id']}'>{$row['title']}</option>";
}
?>
</select>

<input class="form-control mb-2" name="hotel_title" placeholder="Hotel Name">
<textarea class="form-control mb-2" name="hotel_description"></textarea>
<input class="form-control mb-2" type="file" name="hotel_image">

<button class="btn btn-success w-100" name="save_hotel_info">
Save Hotel Info
</button>

</form>
</div>
</div>
</div>


<!-- ================= HOTEL IMAGES ================= -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-header bg-dark text-white text-center">Hotel Images</div>

<div class="card-body">
<form method="POST" enctype="multipart/form-data">

<select class="form-select mb-2" name="hotel_id" required>
<option>Select Hotel</option>
<?php
$res = mysqli_query($conn, "SELECT id, hotel_name FROM package_hotels");
while($row = mysqli_fetch_assoc($res)){
echo "<option value='{$row['id']}'>{$row['hotel_name']}</option>";
}
?>
</select>

<input class="form-control mb-2" type="file" name="hotel_images[]" multiple>

<button class="btn btn-dark w-100" name="save_hotel_images">
Save Images
</button>

</form>
</div>
</div>
</div>


<!-- ================= PACKAGE IMAGES (RESTORED FORM) ================= -->
<div class="col-md-4">
<div class="card shadow">
<div class="card-header bg-warning text-dark text-center">Package Images</div>

<div class="card-body">
<form method="POST" enctype="multipart/form-data">

<select class="form-select mb-2" name="package_id" required>
<option>Select Package</option>
<?php
$res = mysqli_query($conn, "SELECT id, title FROM packages");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<option value='{$row['id']}'>{$row['title']}</option>";
}
?>
</select>

<input class="form-control mb-2" type="file" name="images[]" multiple>

<button class="btn btn-warning w-100" name="save_images">
Save Package Images
</button>

</form>
</div>
</div>
</div>

</div>
</div>
<!-- ================= PACKAGE LIST ================= -->
<div class="card shadow mt-4">
<div class="card-header bg-dark text-white text-center">
    All Packages
</div>

<div class="card-body">

<table class="table table-bordered text-center">
<thead>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Price</th>
    <th>Day</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn, "SELECT * FROM packages ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($res)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['price']; ?> ETB</td>
    <td><?php echo $row['day']; ?></td>

    <td>
        <!-- EDIT -->
        <a href="edit_package.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-primary btn-sm">
           Edit
        </a>

        <!-- DELETE -->
        <a href="delete_package.php?id=<?php echo $row['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Delete this package?')">
           Delete
        </a>
    </td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>
<!-- ================= HOTEL LIST ================= -->

<div class="card shadow mt-4">
<div class="card-header bg-success text-white text-center">
    Hotel Gallery
</div>

<div class="card-body">

<div class="row">

<?php
$res = mysqli_query($conn, "
    SELECT h.*, p.title 
    FROM package_hotels h
    JOIN packages p ON h.package_id = p.id
");

while ($row = mysqli_fetch_assoc($res)) {
?>

<div class="col-md-3 mb-4">
    <div class="card shadow-sm">

        <!-- IMAGE ONLY -->
        <img src="uploads/<?php echo $row['hotel_image']; ?>" 
             class="card-img-top" 
             style="height:180px; object-fit:cover;">

        <div class="card-body text-center">

            <!-- SMALL TITLE -->
            <h6><?php echo $row['hotel_name']; ?></h6>

            <!-- EDIT BUTTON -->
            <a href="hotel_edit.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-primary btn-sm w-100 mb-1">
               Edit
            </a>

            <!-- DELETE BUTTON -->
            <a href="delete_hotel.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm w-100"
               onclick="return confirm('Delete this hotel?')">
               Delete
            </a>

        </div>
    </div>
</div>

<?php } ?>

</div>

</div>
</div>

<!-- ================= IMAGE GALLERY ================= -->
<div class="card shadow mt-4">
<div class="card-header bg-warning text-dark text-center">
    Package Images
</div>

<div class="card-body">

<div class="row">

<?php
$res = mysqli_query($conn, "
    SELECT * FROM package_images
");

while ($row = mysqli_fetch_assoc($res)) {
?>

<div class="col-md-2 mb-3">
    <div class="card shadow-sm">

        <img src="uploads/<?php echo $row['image']; ?>" 
             class="card-img-top" 
             style="height:120px; object-fit:cover;">

        <div class="card-body p-2 text-center">

            <a href="delete_image.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm w-100"
               onclick="return confirm('Delete image?')">
               Delete
            </a>

        </div>

    </div>
</div>

<?php } ?>

</div>

</div>
</div>
<!-- ================= HOTEL IMAGE GALLERY ================= -->
<div class="card shadow mt-4">
<div class="card-header bg-success text-white text-center">
    Hotel Images Gallery
</div>

<div class="card-body">

<div class="row">

<?php
$res = mysqli_query($conn, "
    SELECT hi.*, h.hotel_name 
    FROM hotel_images hi
    JOIN package_hotels h ON hi.hotel_id = h.id
");

while ($row = mysqli_fetch_assoc($res)) {
?>

<div class="col-md-2 mb-3">
    <div class="card shadow-sm">

        <img src="uploads/<?php echo $row['image']; ?>" 
             class="card-img-top"
             style="height:120px; object-fit:cover;">

        <div class="card-body p-2 text-center">

            <small><?php echo $row['hotel_name']; ?></small>

            <a href="delete_hotel_image.php?id=<?php echo $row['id']; ?>" 
               class="btn btn-danger btn-sm w-100 mt-2"
               onclick="return confirm('Delete this image?')">
               Delete
            </a>

        </div>

    </div>
</div>

<?php } ?>

</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
</body>
</html>