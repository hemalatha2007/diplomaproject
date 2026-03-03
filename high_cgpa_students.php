<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Corrected SQL query
$sql = "SELECT full_name, department FROM students WHERE cgpa > 7.5";

$result = $conn->query($sql);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>High CGPA Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }

        table {
            width: 50%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

    <h2>Students with CGPA Above 7.5</h2>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Department</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php else: ?>
        <p>No students found with CGPA above 7.5.</p>
    <?php endif; ?>

</body>
</html>
