<?php
session_start();

if (!isset($_POST['captcha']) || $_POST['captcha'] != $_SESSION['captcha_answer']) {
    die("CAPTCHA failed. Please go back and try again.");
}

// Your existing database and insert code below...

// continue with rest of the code...
$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_hub";
$conn = new mysqli($servername, $username, $password, $database);
ini_set('display_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";
$password = "";
$database = "blood_hub";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$contact = $_POST['contact'];
$address = $_POST['address'];
$blood_group = $_POST['blood_group'];

$sql = "INSERT INTO donors (name, gender, contact, address, blood_group, dob)
VALUES ('$name', '$gender', '$contact', '$address', '$blood_group','$dob')";

if ($conn->query($sql) === TRUE) {
    header("Location: thank_you.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
