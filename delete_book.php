<?php
include 'Database.php';

$id = $_GET['id'];

$conn->query("DELETE FROM bookings WHERE id=$id");

header("Location: manage_booking.php");
?>