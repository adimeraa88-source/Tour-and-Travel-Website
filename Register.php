<?php
include 'Database.php';
include 'header.php';

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. CHECK PASSWORD MATCH FIRST
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {

        // 2. HASH PASSWORD
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $role = "user";

        // 3. INSERT INTO users TABLE (UPDATED)
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role)
                                VALUES (?, ?, ?, ?)");

        $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);

        // 4. EXECUTE
        if ($stmt->execute()) {
            echo "<script>alert('Registration successful'); window.location='login.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow p-4">

                <h3 class="text-center mb-3">Register</h3>

                <form method="POST">

                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

                    <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>

                    <button type="submit" name="register" class="btn btn-primary w-100">
                        Register
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>