<?php


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<style>
    .carouselcopy {
        margin-top: 120px;
    }
</style>

<body class="bg-website">
    <!--Header-->
    <?php include 'navigation/navlinks.php'; ?>


    <!--carousel structure-->
    <div id="carouselExampleAutoplaying" class="carousel slide carouselcopy container d-flex bg-white p-3 rounded-3" data-bs-ride="carousel ">
        <div class="carousel-inner ">
            <div class="carousel-item active">
                <img src="assets/sale2.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="assets/sale3.webp" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="assets/sale5.webp" class="d-block w-100" alt="...">
            </div>
        </div>
        <div class="container-button">


            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

    </div>
    <!--Category Structure-->
    <div class="container text-center bg-white rounded-3" id="category">

        <div class="container text-center mt-5">
            <h1 class="text-start fs-4 pt-3">Category</h1>
            <div class="row py-4">

                <!--Men Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center " style="width: 18rem;">
                        <img src="assets/products/tshirt.avif" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Men's Apparel</p>
                            <a href="category/menApparel.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!--Women Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="assets/products/women.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Women's Apparel</p>
                            <a href="category/womenApparel.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!--Gadgets Category-->
                <div class="col-sm-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="assets/products/gadgets.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Electronic Gadgets</p>
                            <a href="category/Electronicgadgets.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!--Bag Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="assets/products/bag.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Women's Bag</p>
                            <a href="category/womenbag.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!--Men's Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="assets/products/mensbag.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Mens's Bag</p>
                            <a href="category/menbag.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!--Toys Category-->
                <div class="col-sm-4 mt-4">
                    <div class="card bg-highlights align-items-center" style="width: 18rem;">
                        <img src="assets/products/toys.png" class="card-img-top w-100" alt="...">
                        <div class="card-body">
                            <p class="card-text">Toys,Games & Collectibles </p>
                            <a href="category/toy.php" class="btn btn-primary">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>