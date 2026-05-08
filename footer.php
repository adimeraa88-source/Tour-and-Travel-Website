<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Footer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .footer {
        background: linear-gradient(135deg, #111, #1f1f1f);
        color: #ddd;
    }

    .footer a {
        color: #bbb;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer a:hover {
        color: #fff;
        padding-left: 5px;
    }

    .social-icons a {
        display: inline-block;
        margin-right: 10px;
        font-size: 20px;
        transition: 0.3s;
    }

    .social-icons a:hover {
        transform: scale(1.2);
    }

    #topBtn {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        z-index: 999;
    }
</style>

</head>

<body>

<footer class="footer pt-5 pb-4 mt-5">
<div class="container">
    <div class="row align-items-start">

        <!-- ABOUT -->
        <div class="col-md-5 mb-4">
            <h3 class="text-white">Kabdink TravelSite</h3>
            <p>
                Explore Ethiopia’s top destinations with ease. Book tours, hotels, and transport in one place. We help you experience nature, culture, and adventure in a simple way.
            </p>
        </div>

        <!-- CONTACT -->
        <div class="col-md-3 mb-4">
            <h5 class="text-white">Contact</h5>
            <p><i class="bi bi-envelope"></i> kabdinktravel@gmail.com</p>
            <p><i class="bi bi-telephone"></i> +251 919 771 147</p>
            <p><i class="bi bi-geo-alt"></i> Ethiopia</p>
        </div>

        <!-- SOCIAL -->
        <div class="col-md-4 mb-4">
            <h5 class="text-white">Follow Us</h5>

            <div class="social-icons mt-3">
                <a href="#"><i class="bi bi-facebook text-primary"></i></a>
                <a href="#"><i class="bi bi-telegram text-info"></i></a>
                <a href="#"><i class="bi bi-instagram text-danger"></i></a>
                <a href="#"><i class="bi bi-twitter-x text-light"></i></a>
            </div>

            <p class="mt-3">Stay connected for travel updates and offers.</p>
        </div>

    </div>

    <hr class="border-light">

    <div class="text-center">
        <small>© 2026 Kabdink TravelSite. All rights reserved.</small>
    </div>
</div>
</footer>

<!-- BACK TO TOP BUTTON -->
<button id="topBtn" class="btn btn-warning rounded-circle">
    <i class="bi bi-arrow-up"></i>
</button>

<script>
    // Show button on scroll
    let btn = document.getElementById("topBtn");

    window.onscroll = function () {
        if (document.documentElement.scrollTop > 200) {
            btn.style.display = "block";
        } else {
            btn.style.display = "none";
        }
    };

    // Scroll to top
    btn.onclick = function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>