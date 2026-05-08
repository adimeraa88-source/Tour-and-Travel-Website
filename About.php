<?php include "header.php";
include 'Database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
body {
    background: #f8f9fa;
}

.hero {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('uploads/about-bg.jpg');
    background-size: cover;
    background-position: center;
    color: white;
    padding: 80px 20px;
    text-align: center;
    border-radius: 0 0 20px 20px;
}

.section-title {
    font-weight: bold;
    margin-bottom: 20px;
}

.card-custom {
    border: none;
    border-radius: 12px;
    transition: 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
}

.gallery img {
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    transition: 0.3s;
}

.gallery img:hover {
    transform: scale(1.05);
}
</style>
</head>

<body>

<!-- HERO -->
<div class="hero">
    <h1>About Kabdink TravelSite</h1>
    <p>Your trusted partner for exploring Ethiopia’s beauty</p>
</div>

<div class="container py-5">

    <!-- ABOUT TEXT -->
    <div class="text-center mb-5">
        <h2 class="section-title">Who We Are</h2>
        <p class="text-muted">
            Kabdink TravelSite is a growing Ethiopian tourism platform dedicated to connecting travelers with the most beautiful destinations in Ethiopia. For the past <b>2 years</b>, we have successfully organized and supported tours across major destinations including Gondar, Lalibela, Harar, Afar (Dallol & Erta Ale), Omo Valley, and many more cultural and natural attractions. Our focus is to provide safe, affordable, and unforgettable travel experiences for both local and international tourists.
        </p>
    </div>

    <!-- MISSION / VISION -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card card-custom shadow p-4">
                <h4><i class="bi bi-bullseye text-primary"></i> Our Mission</h4>
                <p>
                    To promote Ethiopia’s rich cultural heritage and natural beauty by offering reliable, affordable, and high-quality tourism services that create unforgettable travel experiences.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom shadow p-4">
                <h4><i class="bi bi-eye text-success"></i> Our Vision</h4>
                <p>
                    To become one of Ethiopia’s leading tourism platforms, connecting the world with Ethiopia’s historical, cultural, and natural wonders.
                </p>
            </div>
        </div>

    </div>

    <!-- EXPERIENCE -->
    <div class="text-center mt-5">
        <h3 class="section-title">Our Experience</h3>
        <p class="text-muted">
           Over the last 2 years, we have successfully organized tours across Ethiopia’s top destinations, helping travelers explore ancient history, unique cultures, deserts, mountains, and religious sites. During this time, we have gained strong experience in guiding different types of travelers, handling full trip arrangements, 
           and providing support from booking to the end of the journey. We have worked closely with local communities, drivers, and guides to ensure smooth and safe travel experiences. From challenging desert trips in Afar to cultural tours in Lalibela and Gondar, 
           we have learned how to deliver reliable service and create unforgettable memories for every visitor.
        </p>
    </div>

    <!-- GALLERY -->
 
<div class="mt-5">
    <h3 class="text-center section-title"> Tour Gallery</h3>

    <div class="row gallery g-3">

        <?php
        $res = mysqli_query($conn, "SELECT * FROM about_gallery ORDER BY id DESC");

        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
        ?>

        <div class="col-md-3 col-6">
            <img src="uploads/<?php echo $row['image']; ?>" class="w-100">
        </div>

        <?php
            }
        } else {
            echo "<p class='text-center text-muted'>No gallery images found</p>";
        }
        ?>

    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// simple animation on scroll
window.addEventListener("scroll", function () {
    document.querySelectorAll(".card-custom").forEach(card => {
        card.style.opacity = "1";
    });
});
</script>

</body>
</html>