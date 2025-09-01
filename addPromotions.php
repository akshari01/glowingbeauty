<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body style="background-image: url('./assets/css/dssfd.jpg'); background-size: cover; background-repeat: no-repeat;">
<?php include 'app/layouts/navbar.php';?>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $discount = $_POST['discount'];

    $sql = "INSERT INTO `promotions`(`title`, `description`, `discount`) VALUES ('$title','$description','$discount')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Promotion Added");
        redirect("addPromotions.php");
    } else {
        alert("Failed Query");
        redirect("addPromotions.php");
    }

}
?>
    <div class="box-container" style="width: 1000px; height: 500px; margin-left: 9cm;">
    <div class="container mx-auto" style="color:white; margin-top: -1cm; text-align: left;">
        <br><br>
        <center><h1>Add Promotion</h1></center>
        <form action="addPromotions.php" method="post">
            <div class="form-group">
                <label for="inputTitle">Title</label>
                <input type="text" class="form-control" name="title" id="inputTitle" placeholder="Enter title" required>
            </div>
            <div class="form-group">
                <label for="inputDescription">Description</label>
                <textarea class="form-control" name="description" id="inputDescription" placeholder="Enter description" required></textarea>
            </div>
            <div class="form-group">
                <label for="inputDiscount">Discount</label>
                <input type="text" class="form-control" name="discount" id="inputDiscount" placeholder="Enter discount" required>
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
