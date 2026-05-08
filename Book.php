<?php
session_start();
include 'Database.php';
include 'header.php';
?>

<h3 class="text-center">
Welcome to Kabdink Tour and Travel 
<b><?php echo $_SESSION['username'] ?? ''; ?></b>!
</h3>
<?php
/* ================= CHECK LOGIN ================= */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['user'];

$message = "";

/* ================= BOOKING ================= */
if (isset($_POST['book'])) {

    $fullname   = trim($_POST['fullname']);
    $phone      = trim($_POST['phone']);
    $package_id = intval($_POST['package_id']);
  
    $date       = $_POST['date'];
    $people     = intval($_POST['people']);
    $note       = trim($_POST['message']);

    /* ================= EMAIL CHECK ================= */
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {

        $message = "<div class='alert alert-danger text-center'>
                        Email not registered. Please register first.
                    </div>";

    } else {

        /* ================= PACKAGE CHECK ================= */
        $checkPkg = $conn->prepare("SELECT id FROM packages WHERE id=?");
        $checkPkg->bind_param("i", $package_id);
        $checkPkg->execute();
        $pkgResult = $checkPkg->get_result();

        if ($pkgResult->num_rows == 0) {

            $message = "<div class='alert alert-danger text-center'>
                            Invalid package selected
                        </div>";

        } else {

            /* ================= INSERT BOOKING ================= */
      $stmt = $conn->prepare("
    INSERT INTO bookings 
    (user_id, fullname, phone, package_id, date, people, message)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "issisis",
    $user_id,
    $fullname,
    $phone,
    $package_id,
    $date,
    $people,
    $note
);

if ($stmt->execute()) {

    $message = "<div class='alert alert-success text-center'>
                    Booking successful!
                </div>";

} else {

    $message = "<div class='alert alert-danger text-center'>
                    Error: " . $stmt->error . "
                </div>";
}
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Book Package</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="card shadow p-4">

                <h3 class="text-center mb-4">Book Your Trip</h3>

                <?php echo $message; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="fullname" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <!-- PACKAGE SELECT -->
                    <div class="mb-3">
                        <label>Choose Package</label>
                        <select name="package_id" class="form-select" required>
                            <option value="">Select Package</option>
                            <?php
                            $res = $conn->query("SELECT id, title FROM packages");
                            while ($row = $res->fetch_assoc()) {
                                echo "<option value='{$row['id']}'>{$row['title']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row">

                       

                        <div class="col-md-6 mb-3">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label>People</label>
                        <input type="number" name="people" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Message</label>
                        <textarea name="message" class="form-control"></textarea>
                    </div>

                    <button class="btn btn-dark w-100" name="book">
                        Confirm Booking
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>