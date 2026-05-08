<?php
include "Database.php";

$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM packages WHERE id=$id");

header("Location: admin.php");
?>