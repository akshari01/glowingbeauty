<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body style="background-image: url('./assets/css/dssfd.jpg'); background-size: cover; background-repeat: no-repeat;">
<?php include 'app/layouts/navbar.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $feedback = $_POST['feedback'];
    $email = $_POST['email'];

    $sql = "INSERT INTO `feedbacks`(`name`, `mail`, `feedback`) VALUES ('$name','$email','$feedback')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Feedback Added");
        redirect("manageFeedback.php");
    } else {
        alert("Failed Query");
        redirect("addFeedback.php");
    }

}
?>
    <div class="box-container" style="width: 1000px; height: 450px; margin-left: 9cm;">
    <div class="container mx-auto" style="color:white; margin-top: 0cm; text-align: left;">
        <center><h1>Add Feedback</h1></center>
        <form action="addFeedback.php" method="post">
            <div class="form-group">
                <label for="inputName">Full Name</label>
                <input type="text" class="form-control" name="name" id="inputName" placeholder="Enter name">
            </div>
            <div class="form-group">
                <label for="inputEmail">Email address</label>
                <input type="email" class="form-control" name="email" id="inputEmail" aria-describedby="emailHelp" placeholder="Enter email">
            </div>
            <div class="form-group">
                <label for="feedback">Feedback</label>
                <textarea class="form-control" name="feedback" id="feedback" rows="3"></textarea>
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
