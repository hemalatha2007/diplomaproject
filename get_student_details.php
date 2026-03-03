<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate inputs
if (!isset($_GET['dept']) || !isset($_GET['type'])) {
    die("<p style='color: red;'>Invalid request parameters.</p>");
}

$dept = htmlspecialchars($_GET['dept']); // Sanitize input
$type = $_GET['type'];

if ($type === 'eligible') {
    $sql = "SELECT full_name, reg_no, cgpa FROM students WHERE department = ? AND cgpa > 6";
} else {
    $sql = "SELECT full_name, reg_no, company_name, package FROM students WHERE department = ? AND company_name IS NOT NULL";
}

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("<p style='color: red;'>Database error: " . $conn->error . "</p>");
}

$stmt->bind_param("s", $dept);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>";
    echo "<tr style='background-color: #007bff; color: white;'>";
    echo "<th>Full Name</th><th>Reg No</th>";
    
    if ($type === 'placed') {
        echo "<th>Company Name</th><th>Package</th>";
    } else {
        echo "<th>CGPA</th>";
    }
    echo "</tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['reg_no']) . "</td>";
        
        if ($type === 'placed') {
            echo "<td>" . htmlspecialchars($row['company_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['package']) . "</td>";
        } else {
            echo "<td>" . htmlspecialchars($row['cgpa']) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>No students found for department $dept.</p>";
}

$stmt->close();
$conn->close();
?>
