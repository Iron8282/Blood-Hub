<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST["id"]);
    $name = trim($_POST["name"]);
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $contact = trim($_POST["contact"]);
    $address = trim($_POST["address"]);
    $blood_group = $_POST["blood_group"];

    if (!$name  || !$dob|| !$gender  || !$contact  || !$address || !$blood_group) {
        die("All fields are required.");
    }

    $conn = new mysqli("localhost", "root", "", "blood_hub");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("UPDATE donors SET name=?, dob=?, gender=?, contact=?, address=?, blood_group=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $dob, $gender, $contact, $address, $blood_group, $id);

    if ($stmt->execute()) {
        header("Location: view_donors.php?message=Updated successfully");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: view_donors.php");
    exit();
}