<?php
$servername = "localhost";
$username = "mycleave_admin";
$password = "mycleave@admin"; // Gantikan dengan kata laluan sebenar
$dbname = "mycleave_mycleave";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
