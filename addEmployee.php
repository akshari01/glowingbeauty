<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body style="background-image: url('./assets/css/dssfd.jpg'); background-size: cover; background-repeat: no-repeat;">
<?php include 'app/layouts/navbar.php';?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users`(`role`, `name`, `position`, `email`, `password`, `number`) VALUES ('admin','$name','$position','$email','$password','$number')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Employee Added");
        redirect("manageEmployees.php");
    } else {
        alert("Failed Query");
        redirect("addEmployee.php");
    }

}
?>
    <div class="box-container" style="width: 1000px; height: 600px; margin-left: 9cm;">
    <div class="container mx-auto" style="color:white; margin-top: 0cm; text-align: left;">
        <center><h1>Add Employee</h1></center>
        <form action="addEmployee.php" method="post">
            <div class="form-group">
                <label for="inputName">Name</label>
                <input type="text" class="form-control" name="name" id="inputName" placeholder="Enter name">
            </div>
            <div class="form-group">
                <label for="inputPosition">Position</label>
                <input type="text" class="form-control" name="position" id="inputPosition" placeholder="Enter position">
            </div>
            <div class="form-group">
                <label for="inputEmail">Email address</label>
                <input type="email" class="form-control" name="email" id="inputEmail" aria-describedby="emailHelp" placeholder="Enter email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group">
                <label for="inputPhone">Phone Number</label>
                <input type="tel" class="form-control" name="number" id="inputPhone" placeholder="Enter phone number">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    </div>

    <?php include 'app/layouts/footer.php'; ?>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
