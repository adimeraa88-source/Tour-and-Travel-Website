<?php
session_start();
include 'Database.php';
include 'header.php';
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /* ================= CHECK EMAIL ================= */
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 0) {

        echo "<script>alert('Email not registered. Please register first.');</script>";
        echo "<script>window.location='register.php';</script>";
        exit;
    }

    /* ================= CHECK PASSWORD ================= */
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

        // SESSION
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // REDIRECT
        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: Book.php");
        }
        exit;

    } else {
        echo "<script>alert('Wrong password');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow p-4">

                <h3 class="text-center mb-3">Login</h3>

                <form method="POST">

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <button type="submit" name="login" class="btn btn-success w-100">
                        Login
                    </button>

                </form>

                <p class="text-center mt-3">
                    Don't have account? <a href="register.php">Register</a>
                </p>

            </div>

        </div>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php  include 'footer.php'?>

</body>
</html>