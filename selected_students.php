<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$company_name = isset($_GET['company_name']) ? $_GET['company_name'] : '';

if (!$company_name) {
    die("No company selected.");
}
$stmt = $conn->prepare("SELECT full_name, department, cgpa FROM students WHERE company_name = ?");
$stmt->bind_param("s", $company_name);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Selected Students</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }

        table {
            width: 60%;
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
    <h2>Students Selected for <?php echo htmlspecialchars($company_name); ?></h2>
  
    <table>
        <tr>
            <th>Name</th>
            <th>Department</th>
            <th>CGPA</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>
                <td><?php echo htmlspecialchars($row['cgpa']); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
