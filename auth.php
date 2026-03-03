<?php

//include "connection.php";

// Start session
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['Register Number']);
    $password = $_POST['password'];

    // Fetch user from database
    $stmt = $conn->prepare("SELECT id, first_name, last_name, password_hash FROM users WHERE Register Number = ?");
    $stmt->bind_param("s", $RegisterNumber);
    $stmt->execute();
    $stmt->store_result();

    // Check if user exists
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $first_name, $last_name, $hashed_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $first_name ." ". $last_name;
            header("Location: dashboard.php"); // Redirect to room request page
            exit();
        } else {
            $_SESSION['error'] = "*Invalid password*";
            header("Location: login.php"); // Redirect to login page with error message
            exit();
        }
    } else {
        $_SESSION['error'] = "*Invalid Register Number*";
        header("Location: login.php"); // Redirect to login page with error message
        exit();
    }

    $stmt->close();
}

$conn->close();
?>