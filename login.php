<?php
require 'config.php';
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, username, password, is_verified, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $username, $hashed_password, $is_verified, $role);
    $stmt->fetch();

    if (!$is_verified) {
        echo "Please verify your email before logging in.";
        exit;
    }

    if (password_verify($password, $hashed_password)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
        echo "Login successful. Welcome, $username!";
        // Redirect to role-based dashboard if desired
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "User not found.";
}
?>
