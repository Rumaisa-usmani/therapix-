<?php

$host = 'localhost';
$user = 'therapix';
$password = ''; // default for XAMPP
$database = 'therapix'; // your DB name

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>