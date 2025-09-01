<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $datetime = $_POST['datetime'];
    $address = $_POST['address'];
    $noBridesmaid = $_POST['noBridesmaid'];
    $needskin = $_POST['needskin'];
    
    $sql = "INSERT INTO `bridalreservations`(`name`, `email`, `number`, `datetime`, `address`, `noBridesmaid`, `needskin`) VALUES ('$name','$email','$number','$datetime','$address','$noBridesmaid','$needskin')";
    $result = mysqli_query(db(), $sql);

    if($result){
        alert("Added");
        redirect("addBridalReservation.php");
    } else {
        alert("Failed Query");
        redirect("addBridalReservation.php");
    }
}
?>
    <div class="container mx-auto">
        <br><br>
        <h1>Exclusive for Brides</h1>
        <p>I love working with brides!  You will never be photographed more than on your wedding day, and I want you to cherish those photos for years to come.  A picture perfect bride has great skin, proportionate and symmetrical eyebrows, and gorgeous makeup.  I’ll work with you to achieve a picture perfect look that lasts all day so you can relax and be fully present in the moment.  I offer bridal beauty packages to address your individual needs.
            
        All packages include a makeup preview, strip or individual eyelashes, skin prep, timeless makeup application, and a deluxe touch-up kit on the wedding day.</p>
            
        <p>Beauty starts with healthy skin.  In the busy weeks leading up to the wedding, skincare often goes overlooked. That’s why I’ve incorporated my Bridal Glow facial treatments into some of my packages.  These treatments are designed to help you achieve balanced, healthy skin to serve as a flawless canvas for your makeup.</p>
            
        <p>Symmetrical and proportionate eyebrows are key to your finished look, so I've included eyebrow design sessions into some of my packages. We will start with a consultation to determine what shape and style suits you best and develop a plan to achieve your best brows ever by your wedding day.</p>
        <br>
        <br>
            
        
        <center><h1>Add Reservation </h1></center>
        <form action="addBridalReservation.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="productName">Full Name</label>
                <input type="text" class="form-control" name="name" id="productName" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" aria-describedby="emailHelp" required>
            </div>
            <div class="form-group">
                <label for="phoneNUmber">Phone Number</label>
                <input type="number" class="form-control" name="number" id="phoneNUmber" required>
            </div>
            <div class="form-group">
                <label for="datetime">Date Time</label>
                <input type="datetime-local" name="datetime" class="form-control" id="datetime" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" name="address" id="address" required>
            </div>
            <div class="form-group">
                <label for="noBridesmaid">No of Bridesmaids</label>
                <input type="number" class="form-control" name="noBridesmaid" id="noBridesmaid"required >
            </div>
            <div class="form-group">
                <select class="custom-select" name="needskin" required>
                    <option disabled selected>Do you need skin care ?</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <br><br>
    <?php include 'app/layouts/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
