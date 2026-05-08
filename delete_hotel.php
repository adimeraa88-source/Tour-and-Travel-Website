<?php
include "Database.php";

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM package_hotels WHERE id=$id");

header("Location: Add_package.php");
?>