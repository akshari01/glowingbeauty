<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Management</title>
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

        .booking-table a {
            color: #4CAF50;
            text-decoration: none;
        }

        .booking-table a:hover {
            color: #3e8e41;
        }
    </style>
</head>
<body>
    <div class="booking-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Service</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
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

                    // Get all bookings from the database
                    $sql = "SELECT * FROM bookings";
                    $result = $conn->query($sql);

                    // Display each booking in a table row
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["name"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td>" . $row["service"] . "</td>";
                            echo "<td>" . $row["date"] . "</td>";
                            echo "<td>" . $row["time"] . "</td>";
                            echo "<td><a href='view_booking.php?id=" . $row["id"] . "'>View</a> | <a href='edit_booking.php?id=" . $row["id"] . "'>Edit</a> | <a href='delete_booking.php?id=" . $row["id"] . "' onclick=\"return confirm('Are you sure you want to delete this booking?')\">Delete</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No bookings found</td></tr>";
                    }

                    // Close the database connection
                    $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    <a href="create_booking.php">Create New Booking</a>
</body>
</html>