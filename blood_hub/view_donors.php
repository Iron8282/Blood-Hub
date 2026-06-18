<?php
session_start();
$isAdmin = isset($_SESSION['admin_logged_in']);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_hub";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to calculate age
function calculateAge($dob) {
    $birthDate = new DateTime($dob);
    $today = new DateTime("today");
    return $birthDate->diff($today)->y;
}

$sql = "SELECT * FROM donors ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Donors - Blood Hub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('background.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 1000px;
        }

        h2 {
            text-align: center;
            color: #b30000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ffcccc;
        }

        a {
            color: #b30000;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .not-allowed {
            color: gray;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registered Donors</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Blood Group</th>
                <th>Actions</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $age = calculateAge($row['dob']);
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$age}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['contact']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['blood_group']}</td>
                            <td>";
                    if ($isAdmin) {
                        echo "<a href='edit_donor.php?id={$row['id']}'>Edit</a> | 
                              <a href='delete_donor.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>";
                    } else {
                        echo "<span class='not-allowed'>Not Allowed</span>";
                    }
                    echo "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No donors found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
$conn->close();
?>