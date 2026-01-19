<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Grocery Stor Admin</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include('include/style1.php') ?>


</head>

<body>

    <?php include('include/header1.php') ?>

    <div class="user d-flex">

        <?php include('include/sidebar.php') ?>

        <div class="container">
            <h3 class="mb-4" style="text-align: center;">Order List</h3>

            <table class="table table-bordered table-striped bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>User Name</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- Static sample data -->
                    <tr>
                        <td>1</td>
                        <td>#ORD1001</td>
                        <td>Avik Das</td>
                        <td>₹455</td>
                        <td>COD</td>
                        <td><span class="order-status status-pending">Pending</span></td>
                        <td>04-01-2026</td>
                        <td>
                            <a href="" class="btn btn-sm btn-primary">View</a>
                            <a href="" class="btn btn-sm btn-danger">Cancel</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>