<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Details | Cricket Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('include/link.php'); ?>
    <?php include('include/style.php'); ?>

</head>

<body>

    <!-- HEADER -->
    <?php include('include/header.php') ?>

    <!-- PRODUCT DETAILS -->
    <section class="product-details container">
        <div class="product-box">
            <div class="row align-items-center">

                <!-- IMAGE -->
                <div class="col-md-6 text-center">
                    <div class="product-img">
                        <img src="<?= base_url('uploads/pr_images/' . $product['image']) ?>" alt="">
                    </div>
                </div>

                <!-- INFO -->
                <div class="col-md-6">
                    <div class="item-name"><?= $product['name'] ?></div>
                    <div class="item-details"><?= $product['about_product'] ?></div>
                    <div class="price">₹<?= $product['price'] ?></div>

                    <div class="d-flex align-items-center mt-4 qty-box">
                        <a href="<?= base_url('welcome/payment') ?>" class="buy-now-btn" style="text-decoration: none;">BUY NOW</a>
                        <button class="add-cart-btn">ADD TO CART</button>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ===== FOOTER ===== -->
    <?php include('include/footer.php'); ?>

    <!-- ===== script ===== -->
    <?php include('include/home-script.php'); ?>
</body>

</html>