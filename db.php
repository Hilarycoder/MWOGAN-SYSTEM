<?php
$host = "localhost";
$user = "root";      // replace with your db user
$password = "";      // replace with your db password
$database = "mwogan";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
