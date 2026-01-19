<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('include/link.php'); ?>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #2b1b63 50%, #6a2c91 50%);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sign-up {
            width: 380px;
            padding: 40px 30px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        .sign-up h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 26px;
            font-weight: 600;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            font-size: 18px;
        }

        .input-group input {
            width: 100%;
            margin-top: 8px;
            padding: 10px 5px;
            background: transparent;
            border: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            outline: none;
            color: #fff;
            font-size: 15px;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .sign-btn {
            width: 100%;
            background: linear-gradient(45deg, #8d99ae, #2b2d42, #8d99ae);
            background-size: 200% 200%;
            background-position: left center;
            color: #fff;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            border: none;
            transition: background-position 0.7s ease;
        }

        .sign-btn:hover {
            background-position: right center;
            color: #fff;
        }

        .register-text {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
        }

        .register-text a {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="sign-up">
        <h2>Sign up</h2>

        <form action="<?= base_url('submit') ?>" method="post">

            <div class="input-group">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your Name" required style="width: 100%">
            </div>

            <div class="input-group">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" minlength="3" maxlength="8" placeholder="Password must be 3 – 8 characters long" required style="width: 100%">
            </div>

            <button type="submit" class="sign-btn">Sign Up</button>

            <div class="register-text">
                Do you have an account?
                <a href="<?= base_url('welcome/login') ?>">Login</a>
            </div>

        </form>
    </div>


</body>

</html>