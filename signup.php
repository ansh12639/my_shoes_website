<?php
// Start the session to store error messages or user data if needed
session_start();

// Database connection
include 'db_connection.php'; // Ensure this file contains the correct database connection code

// Get and sanitize POST data
$user_name = trim($_POST['username']);
$user_email = trim($_POST['email']);
$user_password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validate passwords match
if ($user_password !== $confirm_password) {
    header("Location: signup.html?error=password_mismatch");
    exit();
}

// Check if username already exists
$stmt = $conn->prepare("SELECT user_id FROM signup_db WHERE username = ?");
$stmt->bind_param("s", $user_name);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    header("Location: signup.html?error=username_exists");
    exit();
}
$stmt->close();

// Hash the password
// $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

// Insert user into DB
$insert = $conn->prepare("INSERT INTO signup_db (username, user_email, user_password) VALUES (?, ?, ?)");
$insert->bind_param("sss", $user_name, $user_email, $user_password);

if ($insert->execute()) {
    header("Location: success.html");
} else {
    header("Location: signup.html?error=registration_failed");
}
$insert->close();
$conn->close();
?>
