<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Offers and Discounts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .offer-card {
            transition: transform 0.3s;
        }
        .offer-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>


    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1>Special Offers and Discounts</h1>
            <p>Grab these amazing deals before they're gone!</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card offer-card">
                    <div class="card-body">
                        <h5 class="card-title">Early Bird Discount</h5>
                        <p class="card-text">Book your summer vacation now and get 20% off!</p>
                        <p class="card-text"><strong>Use code: EARLY20</strong></p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card offer-card">
                    <div class="card-body">
                        <h5 class="card-title">Last Minute Deals</h5>
                        <p class="card-text">Up to 30% off on select packages for next week!</p>
                        <p class="card-text"><strong>Limited availability</strong></p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card offer-card">
                    <div class="card-body">
                        <h5 class="card-title">Group Discount</h5>
                        <p class="card-text">15% off for groups of 5 or more travelers</p>
                        <p class="card-text"><strong>Use code: GROUP15</strong></p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="mt-5 mb-4">Featured Discounted Packages</h2>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card offer-card">
                    <img src="img/greece.png" class="card-img-top" alt="Greece Package">
                    <div class="card-body">
                        <h5 class="card-title">Greek Island Hopping</h5>
                        <p class="card-text">10 days exploring the beautiful Greek islands</p>
                        <p class="card-text"><del>$2499</del> <strong>Now: $1999</strong></p>
                        <a href="payment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card offer-card">
                    <img src="img/japan.png" class="card-img-top" alt="Japan Package">
                    <div class="card-body">
                        <h5 class="card-title">Japan Cherry Blossom Tour</h5>
                        <p class="card-text">8 days experiencing Japan's cherry blossom season</p>
                        <p class="card-text"><del>$2799</del> <strong>Now: $2299</strong></p>
                        <a href="payment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>