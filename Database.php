<?php
$hostname = "localhost";
$user="root";
$password="";
$database="tour_and_travel_database";
$conn= new mysqli($hostname,$user,$password,$database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully!";





?>