<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Donor ID is required.");
}

$conn = new mysqli("localhost", "root", "", "blood_hub");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM donors WHERE id = $id");

if ($result->num_rows === 0) {
    die("Donor not found.");
}

$donor = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Donor</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            background: url('images/admin.jpg') no-repeat center center fixed;
            background-size: cover;
            padding: 20px;
        }
        .form-container {
            background: white;
            padding: 20px;
            width: 400px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            border: none;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Edit Donor</h2>
    <form action="update_donor.php" method="post">
        <input type="hidden" name="id" value="<?= $donor['id'] ?>">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($donor['name']) ?>" required>

        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?= $donor['dob'] ?>" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="Male" <?= $donor['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $donor['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
        </select>

        <label>Contact:</label>
        <input type="text" name="contact" value="<?= htmlspecialchars($donor['contact']) ?>" required>

        <label>Address:</label>
        <input type="text" name="address" value="<?= htmlspecialchars($donor['address']) ?>" required>

        <label>Blood Group:</label>
        <select name="blood_group" required>
            <?php
            $groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            foreach ($groups as $group) {
                $selected = $donor['blood_group'] == $group ? 'selected' : '';
                echo "<option value='$group' $selected>$group</option>";
            }
            ?>
        </select>

        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>