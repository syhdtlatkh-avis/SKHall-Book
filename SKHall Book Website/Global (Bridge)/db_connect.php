<?php
// Establishes a connection to the MySQL database 'skhall_booking_db'.
// Initializes the $conn object used for all database interactions throughout the app.
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "skhall_booking_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}
?>