<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <?php include('include/link.php'); ?>

    <?php include('include/style.php'); ?>
</head>

<body>

    <?php include('include/header.php'); ?>

    <div class="container mt-5">
        <div class="row">

            <!-- PRODUCT SUMMARY -->
            <div class="col-md-5">
                <div class="card p-3">
                    <img src="<?= base_url('assets/web/images/soyabeen.jpg') ?>">
                    <h4>Fortune Soyabean</h4>
                    <p>Fortune Soya Chunks provide superior protein nutrition for active and growing bodies.
                        Easy to cook and versatile for a variety of Indian dishes.</p>
                    <h5 class="text-success">₹160</h5>
                </div>
            </div>

            <!-- PAYMENT FORM -->
            <div class="col-md-7">
                <div class="card p-4">
                    <h4 class="mb-3" style="text-align: center;">Billing Details</h4>

                    <form action="<?= base_url('Welcome/place_order'); ?>" method="post">

                        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                        <input type="hidden" name="total_price" value="<?= $product['price']; ?>">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone No</label>
                            <input type="phone-no" name="phone-no" class="form-control" required>
                        </div>

                        <!-- Address Details -->
                        <h4 class="section-title">Address Details</h4>

                        <div class="row">
                            <!-- Pincode -->
                            <div class="col-md-6 mb-3">
                                <input type="text" name="pincode" class="form-control" placeholder="Pincode" required>
                            </div>

                            <!-- Locality -->
                            <div class="col-md-6 mb-3">
                                <input type="text" name="locality" class="form-control" placeholder="Locality" required>
                            </div>

                            <!-- Address -->
                            <div class="col-md-12 mb-3">
                                <textarea name="address" class="form-control" rows="3"
                                    placeholder="Address (Area and Street)" required></textarea>
                            </div>

                            <!-- City -->
                            <div class="col-md-6 mb-3">
                                <input type="text" name="city" class="form-control"
                                    placeholder="City / District / Town" required>
                            </div>

                            <!-- State -->
                            <div class="col-md-6 mb-3">
                                <select name="state" class="form-control" required>
                                    <option value="">-- Select State --</option>
                                    <option>West Bengal</option>
                                    <option>Maharashtra</option>
                                    <option>Delhi</option>
                                    <option>Karnataka</option>
                                </select>
                            </div>

                            <!-- Landmark -->
                            <div class="col-md-6 mb-3">
                                <input type="text" name="landmark" class="form-control"
                                    placeholder="Landmark (Optional)">
                            </div>

                            <!-- Alternate Phone -->
                            <div class="col-md-6 mb-3">
                                <input type="text" name="alt_phone" class="form-control"
                                    placeholder="Alternate Phone (Optional)">
                            </div>
                        </div>

                        <!-- Address Type -->
                        <div class="mb-4">
                            <label class="form-label d-block mb-2">Address Type</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="address_type" value="Home" checked>
                                <label class="form-check-label">Home (All day delivery)</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="address_type" value="Work">
                                <label class="form-check-label">Work (10 AM – 5 PM)</label>
                            </div>
                        </div>


                        <div class="mb-3">
                            <label>Payment Method</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="">Select</option>
                                <option value="COD">Cash on Delivery</option>
                                <option value="UPI">UPI</option>
                                <option value="CARD">Debit / Credit Card</option>
                            </select>
                        </div>

                        <button class="btn btn-success w-100">
                            PLACE ORDER
                        </button>

                    </form>
                </div>
            </div>

        </div>
    </div>


    <!-- ===== FOOTER ===== -->
    <?php include('include/footer.php'); ?>

    <!-- ===== script ===== -->
    <?php include('include/home-script.php'); ?>
</body>

</html>