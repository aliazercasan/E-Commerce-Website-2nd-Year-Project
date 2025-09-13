<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Products</title>
</head>
<style>
    .content {
        margin-top: 100px;
    }

    .size {
        font-size: 50px;
    }

    .file-upload {
        position: relative;
        overflow: hidden;
    }

    .file-upload input[type="file"] {
        font-size: 20px;
        position: absolute;
        top: 0;
        right: 0;
        cursor: pointer;
        opacity: 0;
        padding-top: 15px;
    }
</style>

<body>
    <!--Header-->
    <?php include 'header/headeradmin.php'; ?>

    <!--Category Structure-->
    <div class="container text-center content bg-white rounded me-5" id="category">

        <div class="text-center mt-5">
            <h1 class="text-start fs-4 pt-3">Category</h1>
            <div class="row py-4">
                <style>

                </style>
                <!--Men Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center " style="width: 18rem;">
                        <img src="../assets/products/tshirt.avif" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Men's Apparel</p>
                            <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#exampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>



                <!--Men Category Modal Query-->
                <?php include './admin_query/addmen.php'; ?>

                <!--Men Category Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="file-upload">
                                        <i class="bi bi-plus-square size"></i><br>
                                        <label class="file-upload-label mb-4">Choose File</label>
                                        <input type="file" name="image" required>
                                    </div>

                                    <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                    <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                    <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="men-btn">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>



                <!--Women Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="../assets/products/women.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Women's Apparel</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#womenexampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!--Women Category Modal Query-->
                <?php include './admin_query/addwomen.php'; ?>

                <!--Women Category Modal -->
                <div class="modal fade" id="womenexampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="file-upload">
                                        <i class="bi bi-plus-square size"></i><br>
                                        <label class="file-upload-label mb-4">Choose File</label>
                                        <input type="file" name="image" required>
                                    </div>

                                    <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                    <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                    <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="women-btn">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>




                <!--Gadgets Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="../assets/products/gadgets.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Electronic Gadgets</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#gadgetsexampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!--Gadgets Category Modal Query-->
                <?php include './admin_query/addgadgets.php'; ?>

                <!--Gadgets Category Modal -->
                <div class="modal fade" id="gadgetsexampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="file-upload">
                                        <i class="bi bi-plus-square size"></i><br>
                                        <label class="file-upload-label mb-4">Choose File</label>
                                        <input type="file" name="image" required>
                                    </div>

                                    <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                    <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                    <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="gadgets-btn">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>




                <!--Women's Bag Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="../assets/products/bag.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Women's Bag</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#womenbagexampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!--Women's Bag Category Modal Query-->
                <?php include './admin_query/addwomenbag.php'; ?>

                <!--Women's Bag Category Modal -->
                <div class="modal fade" id="womenbagexampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="file-upload">
                                        <i class="bi bi-plus-square size"></i><br>
                                        <label class="file-upload-label mb-4">Choose File</label>
                                        <input type="file" name="image" required>
                                    </div>

                                    <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                    <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                    <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="womenbag-btn">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>



                <!--Men's bag Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="../assets/products/mensbag.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Mens's Bag</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menbagexampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!--Men's Bag Category Modal Query-->
                <?php include './admin_query/addmenbag.php'; ?>

                <!--Men's Bag Category Modal -->
                <div class="modal fade" id="menbagexampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <div class="file-upload">
                                        <i class="bi bi-plus-square size"></i><br>
                                        <label class="file-upload-label mb-4">Choose File</label>
                                        <input type="file" name="image" required>
                                    </div>

                                    <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                    <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                    <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="menbag-btn">Create</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>




                <!--Toys Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="../assets/products/toys.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Toys,Games & Collectibles </p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#toyexampleModal">
                                Add<i class="bi bi-plus-square ms-2 fs-6"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!--Toys Category Modal Query-->
            <?php include './admin_query/addtoys.php'; ?>

            <!--Toys Category Modal-->
            <div class="modal fade" id="toyexampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="file-upload">
                                    <i class="bi bi-plus-square size"></i><br>
                                    <label class="file-upload-label mb-4">Choose File</label>
                                    <input type="file" name="image" required>
                                </div>

                                <input type="text" name="product_name" placeholder="Product Name" required class="form-control"><br>
                                <input type="text" name="price" placeholder="Price" required class="form-control"><br>
                                <input type="text" name="qty" placeholder="Quantity" required class="form-control"><br>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" name="toy-btn">Create</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>