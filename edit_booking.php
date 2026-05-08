<?php
include 'Database.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM bookings WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $package_id = $_POST['package_id'];
    $date = $_POST['date'];
    $people = $_POST['people'];
    $message = $_POST['message'];

    $conn->query("UPDATE bookings SET 
        fullname='$fullname',
        phone='$phone',
        package_id='$package_id',
        date='$date',
        people='$people',
        message='$message'
        WHERE id=$id
    ");

    header("Location: manage_booking.php");
}
?>

<form method="POST">

    <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"><br>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>
    <input type="text" name="package_id" value="<?php echo $row['package_id']; ?>"><br>
    <input type="date" name="date" value="<?php echo $row['date']; ?>"><br>
    <input type="number" name="people" value="<?php echo $row['people']; ?>"><br>

    <textarea name="message"><?php echo $row['message']; ?></textarea><br>

    <button name="update">Update</button>

</form>