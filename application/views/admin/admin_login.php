<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login | Cricket Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(90deg, #8e5ba6, #3a79b8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Segoe UI", sans-serif;
            color: #fff;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .login-box h2 {
            text-align: center;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-box p {
            text-align: center;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .form-control {
            border-radius: 30px;
            padding: 12px 18px;
            border: none;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .btn-login {
            width: 100%;
            border-radius: 30px;
            padding: 12px;
            font-weight: bold;
            background: #1c1c1c;
            color: #4facfe;
            border: none;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #111;
        }

        .admin-icon {
            font-size: 40px;
            text-align: center;
            margin-bottom: 10px;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <div class="admin-icon">🔐</div>
        <h2>Admin Login</h2>
        <p>Access Admin Dashboard</p>

        <form method="post" action="<?= base_url('Welcome/login_process') ?>">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Admin Email" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-login" value="submit">Login</button>
        </form>

        <div class="back-link">
            <a href="<?= base_url('View_web/view_pages') ?>">← Back to Store</a>
        </div>
    </div>

</body>

</html>