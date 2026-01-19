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

        <div class="container">

            <?php if ($uri == 'bnr_edit') { ?>

                <div class="edit">
                    <div class="container">
                        <h1 class="mb-4 text-center">Edit Banner</h1>
                        <form action="<?php echo base_url('Admin/bnr_upd/' . $editdata['id']); ?>" method="post" enctype="multipart/form-data">
                            <div class="text-center mb-4">
                                <label for="image" class="imagesBox" style="width:85%; height:150px; margin:auto; border-radius:15px; overflow:hidden; border:3px solid #fff; cursor: pointer;">
                                    <img src="<?= base_url('uploads/banner_img/' . $editdata['image']); ?>" id="previewImg">
                                </label>
                            </div>

                            <div class="form-group mt-3 d-none">
                                <label class="form-label" for="image">Banner images</label>
                                <input id="image" class="form-control" name="image" type="file" value="<?php echo $editdata['image']; ?>" required>
                                <input id="old_image" class="form-control" name="old_image" type="hidden" value="<?php echo $editdata['image']; ?>">
                            </div>

                            <div class="form-group mt-3">
                                <label class="form-label" for="text">Text</label>
                                <input id="text" class="form-control" name="text" type="text" value="<?php echo $editdata['text']; ?>" required>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="desc">Decription</label>
                                <input id="desc" class="form-control" name="desc" type="text" value="<?php echo $editdata['desc']; ?>" required>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label" for="	url">URL</label>
                                <input id="	url" class="form-control" name="url" type="text"
                                    value="<?php echo $editdata['url']; ?>" required>
                            </div>
                            <div class="form-group text-center mt-3">
                                <input type="submit" class="btn btn-primary" value="UPDATE">
                            </div>
                        </form>
                    </div>
                </div>

            <?php } else { ?>


                <!-- MAIN CONTENT -->
                <main class="content">
                    <!-- CARDS -->
                    <div class="cards">
                        <button type="button" style="float: right; width: 80px" class="btn btn-primary mb-3" data-bs-toggle="modal"
                            data-bs-target=".bd-example-modal-lg">
                            ADD +
                        </button>

                        <!-- ✅ Bootstrap Modal -->
                        <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h1>Add Banner</h1>
                                        <form action="<?= base_url('Admin/bnr_add') ?>" method="post" enctype="multipart/form-data">
                                            <!-- Image preview box -->
                                            <div class="text-center mb-4">
                                                <label for="image" class="imagesBox" style="width:85%; height:150px; margin:auto; border-radius:15px; overflow:hidden; border:3px solid #fff; cursor: pointer;">
                                                    <img src="<?= base_url('assets/web/images/images.jpeg') ?>" id="previewImg" style="width:100%; height:100%; object-fit:cover;">
                                                </label>
                                            </div>

                                            <div class="form-group mt-3 d-none">
                                                <label class="form-label" for="image">Banner Image</label>
                                                <input id="image" class="form-control" name="image" type="file" required>
                                            </div>
                                            <div class="form-group mt-3">
                                                <label class="form-label" for="text">Text</label>
                                                <input id="text" class="form-control" name="text" type="text" required>
                                            </div>
                                            <div class="form-group mt-3">
                                                <label class="form-label" for="desc">Decription</label>
                                                <input id="desc" class="form-control" name="desc" type="text" required>
                                            </div>
                                            <div class="form-group mt-3">
                                                <label class="form-label" for="url">URL</label>
                                                <input id="url" class="form-control" name="url" type="text" required>
                                            </div>
                                            <div class="form-group text-center mt-3">
                                                <input type="submit" class="btn btn-primary" value="SUBMIT">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>

                <!-- ✅ Table Section -->
                <div class="product-details mt-5">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="3%">#</th>
                                <th width="18%">Banner Image</th>
                                <th width="15%">Text</th>
                                <th width="20%">Decription</th>
                                <th width="20%">URL</th>
                                <th width="10%">Short By</th>
                                <th width="10%">Status</th>
                                <th width="15%">Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php $cnt = 1;
                            foreach ($tabledata as $key => $value) { ?>
                                <tr>
                                    <td>
                                        <?php echo $cnt ?>
                                    </td>
                                    <td>
                                        <img src="<?= base_url('uploads/banner_img/' . $value['image']); ?>"
                                            width="80" height="80"
                                            style="object-fit:cover;border-radius:5px;">
                                    </td>

                                    <td>
                                        <?php echo $value['text']; ?>
                                    </td>
                                    <td>
                                        <?php echo $value['desc']; ?>
                                    </td>
                                    <td>
                                        <?php echo $value['desc']; ?>
                                    </td>
                                    <td>
                                        <?php echo $value['short_by']; ?>
                                    </td>
                                    <td>
                                        <?php echo $value['action']; ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-primary" href="<?php echo base_url('Admin/bnr_edit/' . $value['id']); ?>">Edit</a>
                                        <a class="btn btn-danger" href="<?php echo base_url('Admin/bnr_delete/' . $value['id']); ?>">Delete</a>
                                    </td>
                                </tr>
                            <?php $cnt++;
                            } ?>
                        </tbody>
                    </table>
                </div>

            <?php } ?>
        </div>
    </div>



    <?= include('include/script.php') ?>

</body>

</html>