<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>

        body{
            background: #E1ACAC;
        }

        .container1 {
            width: 400px;
            padding: 20px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background-color: white;
        }

        .form-group1 {
            margin-bottom: 20px;
        }

        button {
            width: 100%;
        }

        header {
            position: absolute;
            top: 0;
            width: 100%;
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>
<body>

<?php include 'app/layouts/navbar.php';?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users`(`role`, `name`, `position`, `email`, `password`, `number`) VALUES ('user','$name','user','$email','$password','$number')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Registered");
        redirect("manageEmployees.php");
    } else {
        alert("Failed Query");
        redirect("addEmployee.php");
    }

}

?>
<br><br><br><br>
    <div class="container1 mx-auto">
        
        <form action="register.php" method="post">
            <center><h1>Register Page</h1></center>
            <div class="form-group">
                <label for="inputName">Name</label>
                <input type="text" class="form-control" name="name" id="inputName" placeholder="Enter name">
            </div>
            <div class="form-group1">
                <label for="inputEmail">Email address</label>
                <input type="email" class="form-control" name="email" id="inputEmail" aria-describedby="emailHelp" placeholder="Enter email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group1">
                <label for="inputPhone">Phone Number</label>
                <input type="tel" class="form-control" name="number" id="inputPhone" placeholder="Enter phone number">
            </div>
            <div class="form-group1">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2024 Glowing Beauty</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
