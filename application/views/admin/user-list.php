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


    <div class="user">
        <?php include('include/sidebar.php'); ?>

        <div class="container">

            <h3 class="mb-4" style="text-align: center;">User List</h3>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">User Name</th>
                        <th width="30%">Email</th>
                        <th width="20%">Phone No</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Avik Das</td>
                        <td>avikdas123@gmail.com</td>
                        <td>9876543210</td>
                    </tr>
                </tbody>
            </table>


        </div>
    </div>




    <?= include('include/script.php') ?>

</body>

</html>