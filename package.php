<?php
include "Database.php";
include "header.php";

/* ================= CHECK ID ================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No package ID provided");
}

$id = intval($_GET['id']);

/* ================= PACKAGE ================= */
$pkg = mysqli_query($conn, "SELECT * FROM packages WHERE id=$id");

if (!$pkg || mysqli_num_rows($pkg) == 0) {
    die("Package not found");
}

$package = mysqli_fetch_assoc($pkg);

/* ================= HOTEL ================= */
$hotel = mysqli_query($conn, "SELECT * FROM package_hotels WHERE package_id=$id");

/* ================= PACKAGE IMAGES ================= */
$images = mysqli_query($conn, "SELECT * FROM package_images WHERE package_id=$id");
?>

<div class="container mt-4">

<!-- ================= PACKAGE CARD ================= -->
<div class="card shadow mb-4">
    <div class="card-body">

        <div class="row align-items-center">

            <!-- PACKAGE IMAGES (UNCHANGED) -->
            <div class="col-md-6">
                <div class="row">

                    <?php
                    if (mysqli_num_rows($images) > 0) {
                        while ($img = mysqli_fetch_assoc($images)) {
                    ?>
                            <div class="col-6 mb-2">
                                <img src="uploads/<?php echo $img['image']; ?>" 
                                     class="img-fluid rounded shadow">
                            </div>
                    <?php
                        }
                    } else {
                        echo "<p class='text-center'>No images available</p>";
                    }
                    ?>

                </div>
            </div>

            <!-- TITLE -->
            <div class="col-md-6">
                <h2><?php echo $package['title']; ?></h2>
                <p><?php echo $package['description']; ?></p>
            </div>

        </div>

    </div>
</div>

<!-- ================= HOTEL SECTION ================= -->
<h4 class="text-center mt-4 mb-3">Hotel Information</h4>

<?php
if (mysqli_num_rows($hotel) > 0) {
    while ($h = mysqli_fetch_assoc($hotel)) {
?>

<div class="card shadow-sm mb-4">

    <div class="card-body">

        <!-- HOTEL MAIN INFO -->
        <div class="row align-items-center g-3">

            <div class="col-md-4 text-center">
                <img src="uploads/<?php echo $h['hotel_image']; ?>" 
                     class="img-fluid rounded"
                     style="height:180px; width:100%; object-fit:cover;">
            </div>

            <div class="col-md-8">
                <h5><?php echo $h['hotel_name']; ?></h5>
                <p class="text-muted mb-0">
                    <?php echo $h['hotel_description']; ?>
                </p>
            </div>

        </div>

        <!-- ================= HOTEL GALLERY (FIXED CORRECTLY) ================= -->
        <hr>

        <h6 class="text-center mt-3">Hotel Gallery</h6>

        <div class="row g-2 justify-content-center">

           <?php
/* ✅ CORRECT: USE HOTEL IMAGES TABLE */
$hotel_id = $h['id'];

$img = mysqli_query($conn, "
    SELECT * FROM hotel_images 
    WHERE hotel_id = '$hotel_id'
");

if ($img && mysqli_num_rows($img) > 0) {
    while ($i = mysqli_fetch_assoc($img)) {
?>

        <div class="col-4 col-md-3 mb-2">
            <img src="uploads/<?php echo $i['image']; ?>" 
                 class="img-fluid rounded shadow-sm"
                 style="height:180px; width:100%; object-fit:cover;">
        </div>

<?php
    }
} else {
    echo "<p class='text-center text-muted'>No hotel images</p>";
}
?>
        </div>

    </div>
</div>

<?php } } else { ?>

    <p class="text-center text-muted"><b>Hotel:</b> Not available</p>

<?php } ?>

<!-- ================= BOTTOM INFO ================= -->
<div class="d-flex justify-content-center mt-4">

    <div class="card shadow" style="width: 450px; height: 120px;">

        <div class="card-body d-flex align-items-center">

            <div class="d-flex justify-content-between w-100 text-center">

                <div>
                    <small class="text-muted">Day</small><br>
                    <strong class="text-primary"><?php echo $package['day']; ?></strong>
                </div>

                <div>
                    <small class="text-muted">Price</small><br>
                    <strong class="text-success"><?php echo $package['price']; ?> ETB</strong>
                </div>

                <div class="d-flex align-items-center">
                    <a href="login.php?id=<?php echo $package['id']; ?>" 
                       class="btn btn-warning btn-sm">
                        Book Now
                    </a>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- ================= INCLUDED ================= -->
<div class="text-center mt-4">

    <h4>Tour Package Include :</h4>

    <p>✔ Transport</p>
    <p>✔ Tour Guide</p>
    <p>✔ Hotel Accommodation</p>
    <p>✔ Breakfast</p>
    <p>✔ Entrance Fees</p>
    <p>✔ Local Support</p>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>