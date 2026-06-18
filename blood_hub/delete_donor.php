<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit();
}
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_hub";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM donors WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "Donor deleted successfully. <a href='view_donors.php'>Back to List</a>";
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>