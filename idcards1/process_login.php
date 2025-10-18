<?php
session_start();
include 'includes/db.php';  // Ensure this file contains a valid DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch admin from database
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Compare plain-text password
        if ($password === $row['password']) {
            $_SESSION['admin'] = $username;
            header("Location: student_login.php");
            exit();
        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ Admin not found.";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "⚠️ Invalid access.";
}
