<?php
include "Database.php";
include "header.php";

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM packages WHERE id=$id");
$data = mysqli_fetch_assoc($res);
?>

<div class="container mt-4">
<div class="card shadow">
<div class="card-header bg-primary text-white">Edit Package</div>

<div class="card-body">

<form method="POST">

<input class="form-control mb-2" name="title" 
value="<?php echo $data['title']; ?>" required>

<input class="form-control mb-2" name="price" 
value="<?php echo $data['price']; ?>" required>

<textarea class="form-control mb-2" name="description">
<?php echo $data['description']; ?>
</textarea>

<input class="form-control mb-2" type="date" name="date"
value="<?php echo $data['travel_date']; ?>">

<input class="form-control mb-2" name="day"
value="<?php echo $data['day']; ?>">

<button class="btn btn-success" name="update">
Update Package
</button>

</form>

</div>
</div>
</div>

<?php
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $day = $_POST['day'];

    mysqli_query($conn, "
        UPDATE packages SET
        title='$title',
        price='$price',
        description='$description',
        travel_date='$date',
        day='$day'
        WHERE id=$id
    ");

    echo "<script>alert('Updated Successfully'); window.location='Add_package.php';</script>";
}
?>