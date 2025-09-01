<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body style="background-image: url('./assets/css/dssfd.jpg'); background-size: cover; background-repeat: no-repeat;">
<?php include 'app/layouts/navbar.php';?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productName = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    if(isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['productImage']['tmp_name'];
        
        $imageData = file_get_contents($imageTmpPath);
        
        $base64Image = base64_encode($imageData);

        $sql = "INSERT INTO `products`(`name`, `price`, `description`, `image`) VALUES ('$productName','$price','$description', '$base64Image')";
        $result = mysqli_query(db(), $sql);

        if($result){
            alert("Product Added");
            redirect("manageProducts.php");
        } else {
            alert("Failed Query");
            redirect("addProduct.php");
        }
        
    } else {
        echo "Error: Please select an image.";
    }
}
?>
    <div class="box-container" style="width: 1000px; height: 500px; margin-left: 9cm;">
    <div class="container mx-auto" style="color:white; margin-top: 0cm; text-align: left;">
        <center><h1>Add Product </h1></center>
        <form action="addProduct.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="productName">Product Name</label>
                <input type="text" class="form-control" name="name" id="productName" placeholder="Enter product name">
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" class="form-control" name="price" id="price" aria-describedby="emailHelp" placeholder="Rs.500">
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="input-group mb-3">
                <input type="file" name="productImage" id="productImage" accept="image/jpeg">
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
