<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Form not submitted.";
    header("Location: signup.html");
    exit();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$reg_no = isset($_POST['reg_no']) ? intval($_POST['reg_no']) : 0;
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$department = isset($_POST['department']) ? trim($_POST['department']) : '';
$cgpa = isset($_POST['cgpa']) ? floatval($_POST['cgpa']) : 0.0;
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

if ($password !== $confirm_password) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: signup.html");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO students (reg_no, full_name, email, department, cgpa, password) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("isssds", $reg_no, $full_name, $email, $department, $cgpa, $hashed_password);

    if ($stmt->execute()) {
        if ($cgpa > 6) {
            $company = assignCompany($department);
            $package = assignPackage($department);

            $update_sql = "UPDATE students SET company_name = ?, package = ? WHERE reg_no = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ssi", $company, $package, $reg_no);
            $update_stmt->execute();
            $update_stmt->close();
        }
        $_SESSION['signup_success'] = true;
        header("Location: signup_success.php");
        exit();
    } else {
        $_SESSION['error'] = "Error executing query: " . $stmt->error;
        error_log("Signup Error: " . $stmt->error);
        header("Location: signup.html");
        exit();
    }
} else {
    $_SESSION['error'] = "Error preparing query: " . $conn->error;
    error_log("Signup Error: " . $conn->error);
    header("Location: signup.html");
    exit();
}

function assignCompany($department) {
    $companies = [
        "Computer Engineering" => ["ABC Tech Pvt Ltd", "XYZ Solutions"],
        "Civil Engineering" => ["BuildWell Pvt Ltd", "Construx Ltd"],
        "Mechanical Engineering" => ["MechMaster Industries", "AutoTech Ltd"],
        "Electronics and Electrical Engineering" => ["Eltech Corp", "ElectroMaster Ltd"],
        "Garment Technology" => ["FashionTech Pvt Ltd", "Trendy Apparel Ltd"],
        "Commercial Practice" => ["RetailTech Corp", "SalesForce Ltd"],
        "Computer Technology" => ["SoftWorks Ltd", "DataSolutions"]
    ];
    return $companies[$department][array_rand($companies[$department])];
}

function assignPackage($department) {
    $packages = [
        "Computer Engineering" => ["5 LPA", "6 LPA"],
        "Civil Engineering" => ["4 LPA", "4.5 LPA"],
        "Mechanical Engineering" => ["4.2 LPA", "5 LPA"],
        "Electronics and Electrical Engineering" => ["4.8 LPA", "5.5 LPA"],
        "Garment Technology" => ["3.5 LPA", "4 LPA"],
        "Commercial Practice" => ["3.8 LPA", "4.5 LPA"],
        "Computer Technology" => ["5.2 LPA", "6.5 LPA"]
    ];
    return $packages[$department][array_rand($packages[$department])];
}

$conn->close();
?>