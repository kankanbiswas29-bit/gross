<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #e0f2fe, #fef3c7, #dcfce7);
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* ===== HEADER ===== */
    header {
        background-color: #2c3e50;
        color: #fff;
        padding: 15px 0;
    }

    .header-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 22px;
        font-weight: bold;
    }

    .header-text a {
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-size: 15px;
    }

    .header-text a:hover {
        text-decoration: underline;
    }

    .grocery-items {
        flex: 1;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 30px 20px;
    }

    .grocery {
        text-align: center;
        color: #000;
        font-size: 30px;
        font-weight: 600;
    }

    .grocery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .item-card {
        background-color: #dee2e6;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.55);
        transition: transform 0.3s;
        color: #e6f4ea;
    }


    .item-card:hover {
        transform: translateY(-5px);
    }

    .item-name {
        font-size: 20px;
        font-weight: bold;
        color: #27ae60;
        margin: 10px 0;
    }

    .item-details {
        font-size: 14px;
        color: #555;
        margin-bottom: 15px;
    }

    .price {
        font-size: 18px;
        font-weight: bold;
        color: #9d7add;
    }

    .buy-btn {
        display: inline-block;
        margin-top: 15px;
        padding: 8px 15px;
        background-color: #27ae60;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
    }

    .buy-btn:hover {
        background-color: #219150;
    }

    .item-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    /* ===== FOOTER ===== */
    .footer {
        background-color: #2c3e50;
        color: #fff;
        text-align: center;
        padding: 15px 0;
        font-size: 14px;
    }

    .action {
        display: flex;
        gap: 20px;
    }

    /* Common button style */
    .logout a {
        text-decoration: none;
        background-color: #ffffff;
        color: #6f42c1;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        display: inline-block;
        margin-left: 8px;
        transition: all 0.3s ease;
    }

    .logout a:hover {
        background-color: #6f42c1;
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 42, 42, 0.4);
    }

    /* Banner */
    .banner {
        width: 100%;
        height: 350px;
        background-image: url("assets/images/grocery-banner.jpg");
        /* change path */
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Dark overlay */
    .banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgb(75 133 157 / 55%);

    }

    .banner-content {
        position: relative;
        text-align: center;
        color: #fff;
        z-index: 1;
    }

    .banner-content h1 {
        font-size: 42px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .banner-content p {
        font-size: 18px;
        margin-bottom: 20px;
    }

    .banner-btn {
        padding: 12px 28px;
        background: #28a745;
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
    }

    .banner-btn:hover {
        background: #218838;
    }

    /* ===== PAYMENT PAGE BACKGROUND ===== */
    body {
        background: linear-gradient(to bottom,
                #1f2933 50%,
                /* dark slate (matches navbar) */
                #e9f5d7 50%
                /* light green (fresh grocery feel) */
            );
        font-family: "Segoe UI", Tahoma, sans-serif;
    }

    /* ===== PRODUCT SUMMARY CARD ===== */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        background: #ffffff;
    }

    /* ===== PRODUCT IMAGE ===== */
    .card img {
        width: 100%;
        max-height: 320px;
        object-fit: contain;
        border-radius: 12px;
        background: #f9f9f9;
        padding: 15px;
    }

    /* ===== PRODUCT TITLE ===== */
    .card h4 {
        font-size: 22px;
        font-weight: 700;
        margin-top: 15px;
        color: #2c3e50;
    }

    /* ===== PRODUCT DESCRIPTION ===== */
    .card p {
        font-size: 15px;
        color: #555;
        line-height: 1.6;
        margin: 12px 0;
    }

    /* ===== PRICE ===== */
    .card h5 {
        font-size: 24px;
        font-weight: 700;
        color: #9d7add;
        margin-top: 10px;
    }

    /* ===== PAYMENT FORM CARD ===== */
    .payment-form {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    /* ===== FORM INPUTS ===== */
    .payment-form input,
    .payment-form textarea,
    .payment-form select {
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #ccc;
    }

    .payment-form input:focus,
    .payment-form textarea:focus,
    .payment-form select:focus {
        border-color: #28a745;
        box-shadow: none;
    }

    /* ===== PLACE ORDER BUTTON ===== */
    .payment-form button {
        background: linear-gradient(135deg, #28a745, #218838);
        border: none;
        padding: 12px;
        font-size: 18px;
        font-weight: 600;
        border-radius: 30px;
        transition: all 0.3s ease;
    }

    .payment-form button:hover {
        background: linear-gradient(135deg, #218838, #1e7e34);
        transform: scale(1.03);
    }

    /* ===== MOBILE RESPONSIVE ===== */
    @media (max-width: 768px) {
        .card img {
            max-height: 250px;
        }

        .card h4 {
            font-size: 20px;
        }

        .card h5 {
            font-size: 22px;
        }
    }

    .card {
        box-shadow: none !important;
    }

    /* Reduce gap between sections */
    .section-title {
        margin-top: 32px;
        margin-bottom: 16px;
    }

    /* Reduce input spacing */
    .form-control {
        margin-bottom: 14px;
    }

    /* Remove extra padding from card */
    .checkout-card {
        padding: 24px !important;
    }

    /* Optional: overall form spacing */
    .checkout-wrapper {
        padding: 24px 0;
    }

    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #efe6d8, #d6bfa4);
        font-family: "Segoe UI", sans-serif;
        color: #fff;
    }

    /* HEADER */
    .navbar {
        background: rgba(0, 0, 0, 0.25);
        padding: 15px 40px;
    }

    .navbar-brand {
        font-size: 20px;
        font-weight: bold;
        color: #fff;
    }

    .nav-link {
        color: #fff;
        margin-left: 25px;
        font-weight: 500;
    }

    .nav-link:hover {
        text-decoration: underline;
    }

    /* PRODUCT DETAILS */
    .product-details {
        padding: 70px 0;
    }

    .product-box {
        background: rgb(0 0 0 / 18%);
        backdrop-filter: blur(12px);
        border-radius: 25px;
        padding: 40px;
    }

    .product-img {
        background: #fff;
        border-radius: 20px;
        padding: 20px;
    }

    .product-img img {
        width: 100%;
        height: 350px;
        object-fit: contain;
    }

    .price1 {
        font-size: 28px;
        font-weight: bold;
        color: #000;
        margin: 15px 0;
    }

    .qty-box input {
        width: 80px;
        border-radius: 30px;
        border: none;
        padding: 8px 15px;
        text-align: center;
    }

    .buy-now-btn {
        border-radius: 30px;
        background: #1c1c1c;
        color: #4facfe;
        font-weight: bold;
        border: none;
        padding: 12px 30px;
        margin-left: 15px;
    }

    .add-cart-btn {
        border-radius: 30px;
        background: #1c1c1c;
        color: #4facfe;
        font-weight: bold;
        border: none;
        padding: 12px 30px;
        margin-left: 15px;
    }

    /* FOOTER */
    footer {
        background: rgba(0, 0, 0, 0.25);
        padding: 30px 0;
    }

    footer h6 {
        font-weight: bold;
        margin-bottom: 10px;
    }

    footer a {
        color: #fff;
        text-decoration: none;
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
    }

    footer a:hover {
        text-decoration: underline;
    }

    /* USER PROFILE */
    .profile-card {
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
    }

    .profile-header {
        background: linear-gradient(135deg, #4f46e5, #22c55e);
        color: #fff;
        text-align: center;
        padding: 40px 20px;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: #ffffff;
        color: #4f46e5;
        font-size: 36px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .profile-body {
        padding: 30px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .profile-card label {
        font-size: 14px;
        color: #374151;
        margin-bottom: 6px;
    }

    .profile-card .form-control {
        height: 45px;
        border-radius: 6px;
    }

    .profile-card textarea.form-control {
        height: auto;
    }

    .profile a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #ffffff;
        color: #1f3d2b;
        font-size: 20px;
        margin-top: 5px;
    }

    .carousel-item img {
        width: 100%;
        height: 450px;
        object-fit: cover
    }

    .cart {
        margin-top: 7px;
        position: relative;
        font-size: 22px;
        color: #333;
    }

    .cart a {
        color: #fff;
    }

    .cart span {
        position: absolute;
        top: -4px;
        right: -11px;
        background: red;
        color: #fff;
        font-size: 12px;
        padding: 0px 6px;
        border-radius: 50%;
    }

    .cart-icon {
        position: relative;
        display: inline-block;
        font-size: 22px;
        /* icon size */
        color: #fff;
        /* icon color */
    }

    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: red;
        color: #fff;
        font-size: 12px;
        font-weight: bold;
        width: 18px;
        height: 18px;
        line-height: 18px;
        text-align: center;
        border-radius: 50%;
    }

    .banner-item {
        position: relative;
    }

    .banner-img {
        height: 400px;
        object-fit: cover;
    }

    .banner-timer {
        width: 250px;
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: rgb(255 255 255 / 28%);
        color: #fff;
        padding: 15px 25px;
        border-radius: 10px;
        text-align: center;
    }

    .banner-timer h5 {
        margin-bottom: 5px;
        font-size: 16px;
        font-weight: bold;
        color: #fff;
    }

    .carousel-item h1 {
        position: absolute;
        bottom: 290px;
        left: 22%;
        transform: translateX(-50%);
        color: #fff;
        text-align: center;
        font-size: 40px;
    }

    .carousel-item a {
        width: 250px;
        position: absolute;
        bottom: 135px;
        left: 22%;
        transform: translateX(-50%);
        color: #fff;
        padding: 15px 25px;
        border-radius: 10px;
        text-align: center;
        font-size: 24px;
        background: rgb(255 255 255 / 25%);
    }

    #countdown {
        font-size: 22px;
        font-weight: bold;
        font-family: monospace;
    }

    #countdown span {
        min-width: 30px;
        display: inline-block;
    }

    /* Section background */
    .grocery-items {
        background: #f5e9d8;
        padding: 50px 0;
    }

    /* Proper grid alignment */
    .grocery-items .container {
        max-width: 1200px;
        margin: auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        justify-items: center;
    }

    /* Card box */
    .item-card {
        width: 100%;
        max-width: 340px;
        background: #e6ebee;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease;
    }

    .item-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
    }

    /* Image container fix */
    .item-card img {
        width: 100%;
        height: 240px;
        object-fit: contain;
        background: #fff;
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 15px;
    }

    /* Name */
    .item-name {
        font-size: 20px;
        font-weight: 600;
        color: #28a745;
        margin-bottom: 6px;
    }

    /* Description */
    .item-details {
        font-size: 14px;
        color: #444;
        margin-bottom: 12px;
    }

    /* Price */
    .price {
        font-size: 18px;
        font-weight: 600;
        color: #6f42c1;
        margin-bottom: 15px;
    }

    /* Button */
    .buy-btn {
        background: #28a745;
        color: #fff;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        display: inline-block;
        transition: background 0.3s ease;
    }

    .buy-btn:hover {
        background: #1e7e34;
        color: #fff;
    }

    /* Remove underline from full card link */
    .td-none {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    /* Mobile fix */
    @media (max-width: 576px) {
        .item-card {
            max-width: 100%;
        }
    }
</style>