<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="Tour.php">Kabdink Travel Site</a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="Home.php">Home</a>
                </li>

                <!-- About -->
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>

                <!-- Destinations -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Destinations
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="details.php?id=4">Lalibela</a></li>
                        <li><a class="dropdown-item" href="details.php?id=7">Aksum</a></li>
                        <li><a class="dropdown-item" href="details.php?id=3">Harer</a></li>
                        <li><a class="dropdown-item" href="details.php?id=2">Afar </a></li>
                        <li><a class="dropdown-item" href="details.php?id=8">Gonder</a></li>
                         <li><a class="dropdown-item" href="details.php?id=5">Omo Valley</a></li>
                            <li><a class="dropdown-item" href="details.php?id=6">Neci Sar National Park </a></li>
                         
                    </ul>
                    </ul>
                </li>

              
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Tour Packages
                    </a>
                  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="package.php?id=3">Lalibela Package</a></li>
    <li><a class="dropdown-item" href="package.php?id=4">Aksum Package</a></li>
    <li><a class="dropdown-item" href="package.php?id=6">Harer Package</a></li>
    <li><a class="dropdown-item" href="package.php?id=5">Afar Package</a></li>
    <li><a class="dropdown-item" href="package.php?id=2">Gonder Package</a></li>
    <li><a class="dropdown-item" href="package.php?id=7">Omo Valley Package</a></li>
       <li><a class="dropdown-item" href="package.php?id=1">Neci Sar park Package</a></li>
</ul>
                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>

                <!-- Auth -->
                <li class="nav-item">
                    <a class="nav-link btn btn-warning text-dark ms-2 px-3" href="login.php">Login</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link btn btn-light text-dark ms-2 px-3" href="register.php">Register</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>