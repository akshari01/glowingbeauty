<!DOCTYPE html>
<html lang="en">
<?php include 'app/layouts/head.php';?>
<body>
<?php include 'app/layouts/navbar.php';?>

    <div class="container">
        <br>
        <h1 class="text-center">Products</h1>
        <br>
        <div>
            <p style="font-weight: bold;">Welcome to our bridal jewelry and dress rental , where elegance meets convenience. 
                Discover a stunning collection of meticulously crafted jewelry pieces and exquisite dresses, 
                tailored to elevate your special day. From timeless classics to modern designs, our curated 
                selection ensures every bride finds her perfect match. Experience the luxury of renting high-quality 
                pieces at affordable prices, making your wedding dreams a reality without compromise. Explore our user-friendly
                platform for seamless . Let us be a part of your journey to matrimonial bliss."</p>
            <p style="font-weight: bold;">
            Browse through our extensive collection online, and when you're ready, visit our salon to try out your selected rental items. With our convenient rental service, you can effortlessly find the perfect accessories and attire for your wedding day without the hassle of purchasing. Trust us to make your bridal dreams a reality!"
            </p>
        </div>
        <br>
        <div class="row">
            <?php 
            foreach(fetchProducts() as $product) {
                $base64Image = "data:image/jpeg;base64," . $product['image'];
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?=$base64Image;?>" class="card-img-top" alt="Product Image">
                    <div class="card-body">
                        <h5 class="card-title"><?=$product['name'];?></h5>
                        <p class="card-text"><?=$product['description'];?></p>
                    </div>
                    <div class="card-footer">
                        <p class="card-text"><small class="text-muted">Price: LKR <?=$product['price'];?></small></p>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php include 'app/layouts/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
