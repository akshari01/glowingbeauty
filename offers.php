<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>

    <div class="container">
        <br>
        <h1 class="text-center">Offers</h1>
        <br>
        <?php 
        foreach(fetchOffers() as $offer) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?=$offer['title'];?></h5>
                    <p class="card-text"><?=$offer['description'];?></p>
                    <p class="card-text"><small class="text-muted">Discount: <?=$offer['discount'];?>%</small></p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php include 'app/layouts/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
