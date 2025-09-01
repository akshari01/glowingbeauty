<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
    <style>
        .booking-form {
            width: 300px;
            margin: 0 auto;
            padding: 50px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
        }

        .booking-form label {
            display: block;
            margin-top: 10px;
        }

        .booking-form input[type="text"],
        .booking-form input[type="email"],
        .booking-form select,
        .booking-form input[type="date"],
        .booking-form input[type="time"] {
            width: 100%;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        .booking-form input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .booking-form input[type="submit"]:hover {
            background-color: #3e8e41;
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

        // Display the booking data in a form
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            echo "<div class='booking-form'>";
            echo "<form action='update_booking.php' method='post'>";
            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
            echo "<label for='name'>Name:</label><br>";
            echo "<input type='text' id='name' name='name' value='" . $row["name"] . "' required><br>";
            echo "<label for='email'>Email:</label><br>";
            echo "<input type='email' id='email' name='email' value='" . $row["email"] . "' required><br>";
            echo "<label for='service'>Service:</label><br>";
            echo "<select id='service' name='service' required>";
            echo "<option value='haircut'";
            if ($row["service"] == "haircut") {
                echo " selected";
            }
            echo ">Haircut</option>";
            echo "<option value='haircolor'";
            if ($row["service"] == "haircolor") {
                echo " selected";
            }
            echo ">Hair Color</option>";
            echo "<option value='styling'";
            if ($row["service"] == "styling") {
                echo " selected";
            }
            echo ">Styling</option>";
            echo "</select><br>";
            echo "<label for='date'>Date:</label><br>";
            echo "<input type='date' id='date' name='date' value='" . $row["date"] . "' required><br>";
            echo "<label for='time'>Time:</label><br>";
            echo "<input type='time' id='time' name='time' value='" . $row["time"] . "' required><br>";
            echo "<input type='submit' value='Update Booking'>";
            echo "</form>";
            echo "</div>";
        } else {
            echo "Booking not found";
        }

        // Close the database connection
        $conn->close();
    ?>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>