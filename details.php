<?php
include 'Database.php';
include 'header.php';

// check ID
if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = (int) $_GET['id'];

// 1. GET MAIN DATA
$home = $conn->query("SELECT * FROM home_content WHERE id=$id");

if (!$home || $home->num_rows == 0) {
    die("Destination not found");
}

$home_data = $home->fetch_assoc();

// 2. GET DETAIL IMAGES
$details = $conn->query("SELECT * FROM details WHERE home_id=$id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $home_data['title']; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .detail-img {
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <!-- TITLE -->
    <h2 class="text-center mb-4">
        <?php echo $home_data['title']; ?>
    </h2>

    <!-- MAIN SECTION (IMAGE + TEXT SIDE BY SIDE) -->
    <div class="row align-items-center g-5 mb-5">

        <!-- LEFT IMAGE -->
        <div class="col-md-6">
            <img src="uploads/<?php echo $home_data['image']; ?>" 
                 class="img-fluid rounded shadow">
        </div>

        <!-- RIGHT TEXT -->
        <div class="col-md-6 p-3 bg-light rounded shadow-sm">

            <h4 class="mb-3">About Destination</h4>

            <p><?php echo $home_data['description']; ?></p>

        </div>

    </div>

    <!-- DETAIL IMAGES -->
  <h4 class="text-center mb-4">More Photos</h4>

<div class="container">

    <?php
    if ($details && $details->num_rows > 0) {

        while($row = $details->fetch_assoc()) {
    ?>

        <!-- EACH ITEM -->
        <div class="card mb-3 shadow-sm">
            
            <div class="row g-0 align-items-center">

                <!-- LEFT IMAGE -->
                <div class="col-md-4">
                    <img src="uploads/<?php echo $row['image']; ?>" 
                         class="img-fluid rounded-start">
                </div>

                <!-- RIGHT TEXT -->
                <div class="col-md-8 p-3">

                    <p class="mb-0">
                        <?php echo $row['description']; ?>
                    </p>

                </div>

            </div>

        </div>

    <?php
        }

    } else {
        echo "<p class='text-center'>No images available</p>";
    }
    ?>

</div>

</div>
<div class="card shadow mt-4">
    <div class="card-body text-center">
        <h5 class="mb-3"> Find Your Location</h5>

        <iframe 
    src="https://maps.google.com/maps?q=Ethiopia&z=6&output=embed"
    width="100%" 
    height="400"
    style="border:0;">
</iframe>
    </div>
</div>
<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>