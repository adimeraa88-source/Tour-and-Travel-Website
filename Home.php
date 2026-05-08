<?php include 'Database.php'; ?>
<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour & Travel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Slider */
        .carousel-item img {
            height: 750px;
            object-fit: cover;
        }

        .carousel-caption {
            background: rgba(0,0,0,0.5);
            padding: 10px;
            border-radius: 5px;
        }

        /* Cards */
        .card img {
            height: 220px;
            object-fit: cover;
            transition: 0.4s;
        }

        .card:hover img {
            transform: scale(1.05);
        }
    </style>
</head>

<body>

<!-- SLIDER -->
<div class="container-fluid p-0">

    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">

            <?php
            $result = $conn->query("SELECT * FROM slider");
            $active = true;

            while($row = $result->fetch_assoc()) {
            ?>

            <div class="carousel-item <?php if($active) echo 'active'; ?>">

                <img src="uploads/<?php echo $row['image']; ?>" class="d-block w-100">

                <div class="carousel-caption">
                    <h3><?php echo $row['title']; ?></h3>
                </div>

            </div>

            <?php
            $active = false;
            } 
            ?>

        </div>

        <!-- Buttons -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

</div>

<!-- HOME CARDS -->
<div class="container mt-5">

    <h2 class="text-center mb-4">Our Travel Destination</h2>

    <div class="row">

        <?php
        $result = $conn->query("SELECT * FROM home_content");

        while($row = $result->fetch_assoc()) {
        ?>

        <div class="col-md-4 mb-4">

            <div class="card shadow">

                <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top">

                <div class="card-body text-center">

                    <h5><?php echo $row['title']; ?></h5>

                    <p>
                        <?php echo substr($row['description'], 0, 80); ?>...
                    </p>

                    <!-- SEE MORE BUTTON -->
               <div class="d-flex gap-2 justify-content-center mt-2">

    <!-- SEE MORE -->
    <a href="details.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-dark btn-sm w-50">
        See More
    </a>
<h6 class="text-success">
    Price: <?php echo $row['price']; ?>
</h6>
    <!-- BOOK -->
    <a href="login.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-primary btn-sm w-50">
        Book
    </a>

</div>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>