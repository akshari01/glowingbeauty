<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>
<?php 
if(isset($_GET['action']) && isset($_GET['emp'])) {
    if($_GET['action'] === 'delete') {
        $id = $_GET['emp'];
        
        $sql = "DELETE FROM `products` WHERE `products`.`id` = $id";
        $result = mysqli_query(db(), $sql);

        if($result) {
            alert("Product deleted successfully");
            redirect("manageProducts.php");
        } else {
            alert("Failed to delete product");
            redirect("manageProducts.php");
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $sql = "UPDATE `products` SET `name` = '$name', `price` = '$price', `description` = '$description' WHERE `products`.`id` = $id";
    $result = mysqli_query(db(), $sql);

    if($result) {
        alert("Product updated successfully");
        redirect("manageProducts.php");
    } else {
        alert("Failed to update product");
        redirect("manageProducts.php");
    }
}

?>

<div class="container mx-auto">
    <center><h1>Manage products</h1></center>
    <a href="reports/Productsreports.php">
        <button type="submit" name="generate_report" class="btn btn-primary">Generate Products Report</button>
        </a>
        <br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Description</th>
                <th scope="col">Image</th>
                <th scope="col">Action </th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $i = 0;
        foreach(fetchProducts() as $products) {
            $i++;
            $base64Image = "data:image/jpeg;base64," . $products['image'];
            ?>
            <tr>
                <th scope="row"><?=$i;?></th>
                <td><?=$products['name'];?></td>
                <td><?=$products['price'];?></td>
                <td><?=$products['description'];?></td>
                <td><img src="<?=$base64Image;?>" height="100px"></td>
                <td>
                    <a href="manageProducts.php?action=delete&emp=<?=$products['id'];?>" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateProductModal<?=$products['id'];?>"><i class="fa fa-pencil" aria-hidden="true"></i> Update</button>
                </td>
            </tr>

            <div class="modal fade" id="updateProductModal<?=$products['id'];?>" tabindex="-1" role="dialog" aria-labelledby="updateProductModalLabel<?=$products['id'];?>" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateProductModalLabel<?=$products['id'];?>">Update Product</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="post" action="manageProducts.php">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?=$products['id'];?>">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?=$products['name'];?>">
                                </div>
                                <div class="form-group">
                                    <label for="price">Price</label>
                                    <input type="text" class="form-control" id="price" name="price" value="<?=$products['price'];?>">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description"><?=$products['description'];?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" name="update">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        <?php } ?>
            
        </tbody>
    </table>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2024 Glowing Beauty</p>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
