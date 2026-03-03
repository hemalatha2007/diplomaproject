<?php session_start();
if (!isset($_SESSION['signup_success'])) {
    header("Location: signup.html");
    exit();
}
unset($_SESSION['signup_success']);

$host = "localhost";
$username = "root";
$password = "";
$database = "hemar_wpt";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function getDepartmentCounts($conn) {
    $departments = [
        "Computer Engineering",
        "Garment Technology",
        "Civil Engineering",
        "Mechanical Engineering",
        "Computer Technology",
        "Electronics and Electrical Engineering",
        "Commercial Practice"
    ];

    $counts = [];

    foreach ($departments as $dept) {
        $eligible_count = 0;
        $placed_count = 0;

        $eligible_sql = "SELECT COUNT(*) FROM students WHERE department = ? AND cgpa > 6";
        $eligible_stmt = $conn->prepare($eligible_sql);
        $eligible_stmt->bind_param("s", $dept);
        $eligible_stmt->execute();
        $eligible_stmt->bind_result($eligible_count);
        $eligible_stmt->fetch();
        $eligible_stmt->close();

        $placed_sql = "SELECT COUNT(*) FROM students WHERE department = ? AND company_name IS NOT NULL";
        $placed_stmt = $conn->prepare($placed_sql);
        $placed_stmt->bind_param("s", $dept);
        $placed_stmt->execute();
        $placed_stmt->bind_result($placed_count);
        $placed_stmt->fetch();
        $placed_stmt->close();

        $counts[$dept] = ['eligible' => $eligible_count, 'placed' => $placed_count];
    }
    return $counts;
}
$departmentCounts = getDepartmentCounts($conn);
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Success</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        
        #searchContainer {
            text-align: center;
            margin-bottom: 20px;
        }

        #searchInput {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #Departments {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f0f0f0;
        }

        .count-link {
            cursor: pointer;
            color: #007bff;
            text-decoration: underline;
        }

        .count-link:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
    <div id="searchContainer">
        <input type="number" id="searchInput" placeholder="Enter CGPA to search..." oninput="fetchStudentsByCGPA()">
    </div>

    <div id="Departments" class="tabcontent">
        <table>
            <tr>
                <th>Departments</th>
                <th>Count of Eligible Students</th>
                <th>Count of Placed Students</th>
            </tr>
            <?php foreach ($departmentCounts as $dept => $counts): ?>
                <tr>
    <td><?php echo htmlspecialchars($dept); ?></td>
    <td class="count-link" data-dept="<?php echo htmlspecialchars($dept); ?>" data-type="eligible"><?php echo $counts['eligible']; ?></td>
    <td class="count-link" data-dept="<?php echo htmlspecialchars($dept); ?>" data-type="placed"><?php echo $counts['placed']; ?></td>
</tr>

            <?php endforeach; ?>
        </table>
    </div>

    <div id="searchResults"></div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".count-link").forEach(function (link) {
            link.addEventListener("click", function () {
                let dept = this.getAttribute("data-dept");
                let type = this.getAttribute("data-type");

                fetch('get_student_details.php?dept=' + encodeURIComponent(dept) + '&type=' + encodeURIComponent(type))
                    .then(response => response.text())
                    .then(data => {
                        document.getElementById("searchResults").innerHTML = data;
                    })
                    .catch(error => console.error('Error fetching student details:', error));
            });
        });
    });
    function fetchStudentsByCGPA() {
        let cgpa = document.getElementById("searchInput").value;
        if (cgpa === "") {
            document.getElementById("searchResults").innerHTML = "";
            return;
        }

        fetch('search_students.php?cgpa=' + encodeURIComponent(cgpa))
            .then(response => response.text())
            .then(data => {
                document.getElementById("searchResults").innerHTML = data;
            })
            .catch(error => console.error('Error fetching data:', error));
    }
</script>
</body>
</html>