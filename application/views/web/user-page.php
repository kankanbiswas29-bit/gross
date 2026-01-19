<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include('include/link.php'); ?>

    <!-- Main CSS -->
    <?php include('include/style.php'); ?>
</head>

<body>

    <?php include('include/header.php'); ?>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="profile-card">

                    <!-- Profile Header -->
                    <div class="profile-header">
                        <div class="profile-avatar">
                            <span>AD</span>
                        </div>
                        <h4 class="mt-3">Avik Das</h4>
                        <p class="text-muted">avikdas123@gmail.com</p>
                    </div>

                    <!-- Profile Body -->
                    <div class="profile-body">

                        <!-- Personal Info -->
                        <h5 class="section-title">Personal Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Name</label>
                                <input type="text" class="form-control" value="Avik Das">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" value="avikdas123@gmail.com">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone</label>
                                <input type="text" class="form-control" value="9876543210">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>City</label>
                                <input type="text" class="form-control" value="Kolkata">
                            </div>
                        </div>

                        <!-- Address -->
                        <h5 class="section-title mt-4">Address</h5>

                        <textarea class="form-control mb-3" rows="3" style="text-align: center;">Salt Lake, Sector V, Kolkata, West Bengal</textarea>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <button class="btn btn-outline-secondary">Change Password</button>
                            <button class="btn btn-primary px-4">Update Profile</button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- ===== FOOTER ===== -->
    <?php include('include/footer.php'); ?>
</body>

</html>