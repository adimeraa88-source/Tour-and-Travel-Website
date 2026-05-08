<?php include "header.php"; 



include "Database.php";

if (isset($_POST['send'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // CHECK IF EMAIL EXISTS
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        echo "<script>alert('Email not registered. Please sign up first.');</script>";
    } else {

        // INSERT MESSAGE
        $stmt = $conn->prepare("
            INSERT INTO contact_messages (name, email, message)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Message sent successfully');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body {
        background: #f8f9fa;
    }

    .contact-card {
        border: none;
        border-radius: 12px;
    }

    .contact-header {
        background: #111;
        color: white;
        padding: 20px;
        border-radius: 12px 12px 0 0;
    }

    .info-box {
        background: white;
        padding: 20px;
        border-radius: 10px;
        height: 100%;
    }

    iframe {
        border-radius: 10px;
    }
</style>
</head>

<body>

<div class="container py-5">

    <!-- TITLE -->
    <div class="text-center mb-4">
        <h2>Contact Us</h2>
        <p class="text-muted">We are here to help you plan your journey</p>
    </div>

    <div class="row g-4">

        <!-- CONTACT FORM -->
        <div class="col-md-7">
            <div class="card contact-card shadow">

                <div class="contact-header">
                    <h4>Send Message</h4>
                </div>

                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>

                        <div class="mb-3">
                            <label>Message</label>
                            <textarea name="message" rows="5" class="form-control" placeholder="Write your message..." required></textarea>
                        </div>

                        <button class="btn btn-dark w-100" name="send">
                            Send Message
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <!-- CONTACT INFO -->
        <div class="col-md-5">

            <div class="info-box shadow mb-3">
                <h5>Contact Info</h5>
                <p><i class="bi bi-envelope"></i> kabdinktravel@gmail.com</p>
                <p><i class="bi bi-telephone"></i> +251 919 771 147</p>
                <p><i class="bi bi-geo-alt"></i> Ethiopia</p>
            </div>

            <div class="info-box shadow">
                <h5>Our Location</h5>

                <!-- Google Map (Ethiopia default) -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.00!2d38.7578!3d8.9806!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0!2zODnCsDU4JzUwLjEiTiAzOMKwNDUnMjcuOSJF!5e0!3m2!1sen!2set!4v1"
                    width="100%" height="200" style="border:0;" allowfullscreen>
                </iframe>

            </div>

        </div>

    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>