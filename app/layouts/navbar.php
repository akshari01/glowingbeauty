<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Glowing Beauty Salon</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
                <a class="nav-link" href="index.php">Home</a>
            </li>
            <?php if(isLogged()){ ?>
                <?php if(getLoggedRole() == "admin") { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="addBooking.php">Add Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="addEmployee.php">Add Employee</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="addProduct.php">Add Product</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="addPromotions.php">Add Promotions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manageBookings.php">Manage Bookings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manageEmployees.php">Manage Employees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manageFeedback.php">Manage Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manageProducts.php">Manage Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manageBridalReservations.php">Manage Bridal Reservation</a>
                    </li>
                <?php } else  { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="addBridalReservation.php">Add Bridal Reservation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="offers.php">Offers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="addFeedback.php">Add Feedback</a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            <?php } else {  ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>
            <?php } ?>
            
        </ul>
    </div>
</nav>