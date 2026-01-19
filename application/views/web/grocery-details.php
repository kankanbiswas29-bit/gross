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

    <!-- Banner Section -->
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">
            <?php
            foreach ($banner as $bnr) { ?>
                <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                    <img src="<?= base_url('uploads/banner_img/' . $bnr['image']) ?>" class="d-block" alt="Banner Image">
                </div>
            <?php } ?>
        </div>

        <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

    <!-- product -->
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

    <!-- Offer Banner Section -->
    <div id="carouselExampleControls" class="carousel slide mb-3" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            foreach ($offer_banner  as $ofr) { ?>
                <div class="carousel-item <?= ($i == 0) ? 'active' : '' ?>">
                    <img src="<?= base_url('uploads/offer_banner_img/' . $ofr['image']) ?>" class="d-block" alt="Banner Image">
                    <h1>Herry up offer start</h1>
                    <a href="" class="buy-btn">Shop Now</a>
                    <div class="banner-timer">
                        <h5>🔥 Offer Ends In</h5>
                        <div id="countdown">
                            <span id="hours">00</span>:
                            <span id="minutes">00</span>:
                            <span id="seconds">00</span>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <button class="carousel-control-prev" type="button"
            data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button"
            data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

    <!-- ===== FOOTER ===== -->
    <?php include('include/footer.php'); ?>

    <!-- ===== script ===== -->
    <script>
        const offerEndTime = new Date("<?= $offer_banner[0]['offer_end_date'] ?>").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const diff = offerEndTime - now;

            if (diff <= 0) {
                document.getElementById("countdown").innerHTML = "EXPIRED";
                return;
            }

            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            const seconds = Math.floor((diff / 1000) % 60);

            document.getElementById("hours").innerText = String(hours).padStart(2, '0');
            document.getElementById("minutes").innerText = String(minutes).padStart(2, '0');
            document.getElementById("seconds").innerText = String(seconds).padStart(2, '0');
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>

</body>

</html>