<?php
session_start();
$number1 = rand(1,10);
$number2 = rand(1,10);
$_SESSION['captcha_answer'] =
$number1 + $number2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Donor - Blood Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('images/register.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-container {
            background-color: rgba(0, 0, 0, 0.85);
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            color: white;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: none;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: crimson;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 1em;
            margin-top: 20px;
            cursor: pointer;
        }

        button:hover {
            background-color: darkred;
        }

        @media (max-width: 600px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Register as a Donor</h2>
        <form action="save_donor.php" method="POST">
            <label for="name">Full Name</label>
            <input type="text" name="name" required>

            <label for="dob">Date of Birth</label>
            <input type="date" name="dob" required>

            <label for="gender">Gender</label>
            <select name="gender" required>
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>

            <label for="contact">Contact Number</label>
            <input type="text" name="contact" required>

            <label for="address">Address</label>
            <input type="text" name="address" required>

            <label for="blood_group">Blood Group</label>
            <select name="blood_group" required>
                <option value="">Select</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
            </select>
            <label>What is <?php echo "$number1 + $number2"; ?>?</label>
            <input type="text"name="captcha"required>
            <button type="submit">Register Donor</button>
        </form>
    </div>

</body>
</html>