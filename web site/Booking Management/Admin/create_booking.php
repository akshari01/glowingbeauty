<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Booking</title>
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
    <div class="booking-form">
        <form action="insert_booking.php" method="post">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" required><br>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br>
            <label for="service">Service:</label><br>
            <select id="service" name="service" required>
                <option value="Manicure">Manicure</option>
                <option value="Pedicure">Pedicure</option>
                <option value="Makeup">Makeup</option>
                <option value="Hairstyle">Hairstyle</option>
                <option value="Hair cuts">Hair cuts</option>
                <option value="Eyebrow design">Eyebrow design</option>
                <option value="Waxing">Waxing</option>
                <option value="Skin cleansing">Skin cleansing</option>
            </select><br>
            <label for="date">Date:</label><br>
            <input type="date" id="date" name="date" required><br>
            <label for="time">Time:</label><br>
            <input type="time" id="time" name="time" required><br>
            <input type="submit" value="Create Booking">
        </form>
    </div>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>