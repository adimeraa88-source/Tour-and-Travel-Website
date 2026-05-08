<?php
include "Database.php";

$id = intval($_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM package_hotels WHERE id=$id");
$data = mysqli_fetch_assoc($res);
?>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-2" name="hotel_name"
value="<?php echo $data['hotel_name']; ?>">

<textarea class="form-control mb-2" name="hotel_description">
<?php echo $data['hotel_description']; ?>
</textarea>

<img src="uploads/<?php echo $data['hotel_image']; ?>" width="120"><br><br>

<input type="file" name="hotel_image" class="form-control mb-2">

<button name="update" class="btn btn-success">Update Hotel</button>

</form>

<?php
if (isset($_POST['update'])) {

    $name = $_POST['hotel_name'];
    $desc = $_POST['hotel_description'];

    if (!empty($_FILES['hotel_image']['name'])) {

        $img = time() . "_" . $_FILES['hotel_image']['name'];
        move_uploaded_file($_FILES['hotel_image']['tmp_name'], "uploads/" . $img);

        mysqli_query($conn, "
            UPDATE package_hotels 
            SET hotel_name='$name', hotel_description='$desc', hotel_image='$img'
            WHERE id=$id
        ");

    } else {
        mysqli_query($conn, "
            UPDATE package_hotels 
            SET hotel_name='$name', hotel_description='$desc'
            WHERE id=$id
        ");
    }

    echo "<script>alert('Hotel updated'); window.location='admin.php';</script>";
}
?>