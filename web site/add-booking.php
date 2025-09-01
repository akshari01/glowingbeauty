<?php include '../app/main.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Page Title</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="styleall.css" rel="stylesheet">
</head>

<body style="background-image: url('dssfd.jpg'); background-size: cover; background-repeat: no-repeat;">
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $service = $_POST['service'];
    $datetime = $_POST['datetime'];

    $sql = "INSERT INTO `booking`(`name`, `email`, `service`, `datetime`) VALUES ('$name','$email','$service','$datetime')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Booking Added");
        redirect("../index.php");
    } else {
        alert("Failed Query");
        redirect("../index.php");
    }

}
?>
    <div class="box-container" style="width: 1000px; height: 500px; margin-left: 9cm;">
    <div class="container mx-auto" style="color:white; margin-top: -1cm; text-align: left;">
        <br><br>
        <center><h1>Add Bookings</h1></center>
        <form action="add-booking.php" method="post">
            <div class="form-group">
                <label for="inputName">Name</label>
                <input type="text" class="form-control" name="name" id="inputName" placeholder="Enter name" required>
            </div>
            <div class="form-group">
                <label for="inputEmail">Email address</label>
                <input type="email" class="form-control" name="email" id="inputEmail" aria-describedby="emailHelp" placeholder="Enter email" required>            </div>
            <div class="form-group">
                <label for="inputName">Services</label> 
                <select class="custom-select" name="service">
                    <option disabled selected>Select a service</option>
                    <option value="Hair Cuts">Hair Cuts</option>
                    <option value="Pedicure">Pedicure</option>
                    <option value="Hairstyle">Hairstyle</option>
                    <option value="Makeup">Makeup</option>
                    <option value="Eyebrow Design">Eyebrow Design</option>
                    <option value="Waxing">Waxing</option>
                    <option value="Skin Cleansing">Skin Cleansing</option>
                </select>
            </div>
            <div class="form-group">
                <label for="datetime">Date Time</label>
                <input type="datetime-local" name="datetime" class="form-control" id="datetime">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    </div>

<br><br><br><br><br><br><br><br>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
