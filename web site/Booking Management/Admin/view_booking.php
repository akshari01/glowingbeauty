<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking</title>
    <style>
        .booking-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .booking-table th,
        .booking-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .booking-table th {
            background-color: #4CAF50;
            color: white;
        }

        .booking-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <?php
        // Connect to the database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "booking_db";
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Get the booking data from the URL parameter
        $id = $_GET['id'];
        $sql = "SELECT * FROM bookings WHERE id=$id";
        $result = $conn->query($sql);

        // Display the booking data in a table
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<table class='booking-table'>";
            echo "<tr><th>Name:</th><td>" . $row["name"] . "</td></tr>";
            echo "<tr><th>Email:</th><td>" . $row["email"] . "</td></tr>";
            echo "<tr><th>Service:</th><td>" . $row["service"] . "</td></tr>";
            echo "<tr><th>Date:</th><td>" . $row["date"] . "</td></tr>";
            echo "<tr><th>Time:</th><td>" . $row["time"] . "</td></tr>";
            echo "</table>";
        } else {
            echo "Booking not found";
        }

        // Close the database connection
        $conn->close();
    ?>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>