<?php
$uri = $this->uri->segment(2);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Grocery Stor Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- style -->
    <?php include('include/style1.php') ?>

</head>

<body>

    <!-- HEADER -->
    <?php include('include/header1.php') ?>


    <div class="stock">
        <!-- SIDEBAR -->
        <?php include('include/sidebar.php') ?>
        <h1 class="dashboard">Welcome To Dashboard</h1>
    </div>



    <?= include('include/script.php') ?>
</body>

</html>