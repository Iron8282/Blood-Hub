<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Blood Hub</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/admin.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            opacity: 0.8;
            max-width: 600px;
            margin: 100px auto;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        h1 {
            color: #b30000;
            margin-bottom: 30px;
        }

        .dashboard-link {
            display: block;
            margin: 15px 0;
            padding: 14px 25px;
            background-color: #b30000;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            transition: background 0.3s;
        }

        .dashboard-link:hover {
            background-color: #800000;
        }

        .logout {
            margin-top: 30px;
            font-size: 14px;
        }

        .logout a {
            color: #b30000;
            text-decoration: none;
        }

        .logout a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Welcome, Admin</h1>
        <a class="dashboard-link" href="donor_form.php">Register New Donor</a>
        <a class="dashboard-link" href="view_donors.php">View Donors</a>
        <a class="dashboard-link" href="search_donor.php">Search Donor</a>

        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>
