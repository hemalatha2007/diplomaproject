<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hemar_wpt";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$reg_no = $_POST['reg_no'];
$password = $_POST['password'];
$sql = "SELECT * FROM students WHERE reg_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $reg_no);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        // Set session variables
        $_SESSION['reg_no'] = $reg_no;
        $_SESSION['signup_success'] = true;
        $_SESSION['logged_in'] = true;
        header("Location: signup_success.php");
        exit();
    } else {
        echo "<script>alert('Invalid password!'); window.location.href='login.html';</script>";
        exit();
    }
} else {
    echo "<script>alert('No user found with this register number!'); window.location.href='signup.html';</script>";
    exit();
}
$stmt->close();
$conn->close();
?>
