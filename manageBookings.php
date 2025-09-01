<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>
<?php 

if(isset($_GET['action'])){
    $id = $_GET['bookid'];
    
    $sql = "DELETE FROM `booking` WHERE `booking`.`id` = $id";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("done");
        redirect("manageBookings.php");
    } else {
        alert("Query Failed");
        redirect("manageBookings.php");
    }
}

?>
    <div class="container mx-auto">
        <center><h1>Manage Bookings</h1></center>
        <a href="reports/Bookingreports.php">
        <button type="submit" name="generate_report" class="btn btn-primary">Generate Booking Report</button>
        </a>
        <br>
        <table class="table table-bordered">
            <thead>
                <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Service</th>
                <th scope="col">Date</th>
                <th scope="col">Action </th>
                </tr>
            </thead>
            <tbody>
            <?php 
                $i = 0;
                foreach(fetchBookings() as $bookings) {
                    $i++;
                ?>
                <tr>
                    <th scope="row"><?=$i;?></th>
                    <td><?=$bookings['name'];?></td>
                    <td><?=$bookings['email'];?></td>
                    <td><?=$bookings['service'];?></td>
                    <td><?=$bookings['datetime'];?></td>
                    <td><a href="manageBookings.php?action=true&bookid=<?=$bookings['id'];?>"><button type="button" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i> Delete</button></a></td>
                </tr>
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
