<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    // Check if email exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    
    if ($check->num_rows > 0) {
        $_SESSION['message'] = "Email already exists!";
        $_SESSION['message_type'] = "danger";
    } else {
        // Insert new user
        $insert = $conn->query("INSERT INTO users (name, email, password, role) 
                              VALUES ('$name', '$email', '$password', '$role')");
        
        if ($insert) {
            $_SESSION['message'] = "Registration successful! Please login.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error: " . $conn->error;
            $_SESSION['message_type'] = "danger";
        }
    }
    
    header("Location: index.php");
    exit();
}
?>