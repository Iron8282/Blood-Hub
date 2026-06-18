<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Donor - Blood Hub</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url('images/donorsearch.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: #fff;
        }

        .search-container {
            background-color: rgba(0, 0, 0, 0.7);
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 15px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.8em;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        select, button {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: none;
            border-radius: 6px;
            font-size: 1em;
        }

        button {
            margin-top: 20px;
            background-color: crimson;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background-color: darkred;
        }

        @media (max-width: 600px) {
            .search-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="search-container">
        <h2>Search Donor</h2>
        <form action="search_result.php" method="GET">
            <label for="blood_group">Select Blood Group:</label>
            <select name="blood_group" required>
                <option value="">--Select Blood Group--</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>AB+</option>
                <option>AB-</option>
                <option>O+</option>
                <option>O-</option>
            </select>
            <button type="submit">Search</button>
        </form>
    </div>
</body>
</html>