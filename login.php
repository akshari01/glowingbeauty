<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // alert(password_hash("test", PASSWORD_DEFAULT));
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query  = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query(db(), $query);
    if(mysqli_num_rows($result) == 1){
        while ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['loggedin'] = true;

                alert("Login Done");
                redirect("index.php");
            } else {
                alert("Invalid Password");
                redirect("login.php");
            }      
        }
    } else {
        alert("Invalid Email or Password");
        redirect("login.php");
    }  
}
?> 
<head>
    <style>
        body {
            position: relative;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #E1ACAC;
        }

        .container {
            width: 400px;
            padding: 20px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background-color: white;
        }

        .form-group {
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

        footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 10px 0;
        }
    </style>
</head>
<body>
    <header>
        <?php include 'app/layouts/navbar.php';?>
    </header>
    
    <div class="container">
        <form action="login.php" method="post">
            <h1 class="text-center">Login Page</h1>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp" placeholder="Enter email" required>
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2024 Glowing Beauty</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
