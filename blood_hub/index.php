<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "bloodhub");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $blood_group = $_POST['blood_group'];

    $sql = "INSERT INTO donors (name, age, gender, contact, address, blood_group)
            VALUES ('$name', $age, '$gender', '$contact', '$address', '$blood_group')";
    
    if ($conn->query($sql) === TRUE) echo "Donor information saved successfully!";
    else echo "Error: " . $conn->error;

    $conn->close();
}
?>

<form method="post">
    <h2>Blood Hub Donor Form</h2>
    Name: <input type="text" name="name" required><br>
    Age: <input type="number" name="age" required><br>
    Gender: 
    <select name="gender">
        <option>Male</option><option>Female</option><option>Other</option>
    </select><br>
    Contact No: <input type="text" name="contact" required><br>
    Address: <input type="text" name="address" required><br>
    Blood Group: 
    <select name="blood_group">
        <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
        <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
    </select><br>
    <input type="submit" value="Submit">
</form>
