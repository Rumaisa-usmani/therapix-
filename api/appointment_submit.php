<?php
session_start();
include '../db.php'; // your DB connection file

// Get data from POST
$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['appointment_date'];
$therapist = $_POST['therapist_name'];
$sessionType = $_POST['session_type'];

// Optional: Validate or sanitize here

// Insert into DB (sample query – adjust table name & fields)
$stmt = $conn->prepare("INSERT INTO appointments (first_name, last_name, email, phone, appointment_date, therapist_name, session_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param("sssssss", $firstName, $lastName, $email, $phone, $date, $therapist, $sessionType);

header("Location: ../appoinment.php");
if ($stmt->execute()) {
} else {
    echo "Error booking appointment: " . $stmt->error;
}
?>
