<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_hub";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM donors";
$result = $conn->query($sql);

echo "<h2>Available Blood Donors</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>Name</th><th>Age</th><th>Gender</th>
        <th>Contact</th><th>Address</th><th>Blood Group</th>
      </tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['gender']}</td>
                <td>{$row['contact']}</td>
                <td>{$row['address']}</td>
                <td>{$row['blood_group']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No donors available</td></tr>";
}

echo "</table>";
$conn->close();
?>