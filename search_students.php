<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['cgpa']) && is_numeric($_GET['cgpa'])) {
    $cgpa = floatval($_GET['cgpa']);
    
    $sql = "SELECT reg_no, full_name, department, cgpa FROM students WHERE cgpa = ?";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        die("<p style='color: red;'>SQL Error: " . $conn->error . "</p>");
    }
    
    $stmt->bind_param("d", $cgpa);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: left;'>";
        echo "<tr style='background-color: #007bff; color: white;'>
                <th>Register No</th>
                <th>Name</th>
                <th>Department</th>
                <th>CGPA</th>
              </tr>";
        
        while ($row = $result->fetch_assoc()) {
            $regNo = !empty($row['reg_no']) ? htmlspecialchars($row['reg_no']) : 'N/A';
            echo "<tr>
                    <td>{$regNo}</td>
                    <td>" . htmlspecialchars($row['full_name']) . "</td>
                    <td>" . htmlspecialchars($row['department']) . "</td>
                    <td>" . htmlspecialchars($row['cgpa']) . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: red;'>No students found with CGPA " . htmlspecialchars($cgpa) . ".</p>";
    }
    
    $stmt->close();
} else {
    echo "<p style='color: red;'>Invalid CGPA value.</p>";
}

$conn->close();
?>
