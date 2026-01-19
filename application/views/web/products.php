<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Grocery Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('include/link.php'); ?>

    <?php include('include/style.php'); ?>
</head>

<body>

    <!-- ===== HEADER ===== -->
    <?php include('include/header.php'); ?>


    <h1 class="grocery mt-4">Available All Grocery Items</h1>


    <div class="grocery-items">
        <div class="container">
            <?php foreach ($product as $item) { ?>
                <div class="item-card">
                    <a href="<?= base_url('Welcome/details_products/' . $item['id']) ?>" class="td-none">

                        <img src="<?= base_url('uploads/pr_images/' . $item['image']) ?>" alt="">
                        <div class="item-name"><?= $item['name'] ?></div>
                        <div class="item-details"><?= $item['about_product'] ?></div>
                        <div class="price">₹<?= $item['price'] ?></div>
                        <a href="#" class="buy-btn">Add to Cart</a>
                        
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>



    <!-- ===== FOOTER ===== -->
    <?php include('include/footer.php'); ?>

    <!-- ===== script ===== -->
    <?php include('include/home-script.php'); ?>
</body>

</html>