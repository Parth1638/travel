<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Travel Packages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .package-card {
            transition: transform 0.3s;
        }
        .package-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>


    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1>Explore Our Travel Packages</h1>
            <p>Find the perfect getaway for your next adventure</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row mb-4">
            <div class="col-md-6">
                <form class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="Search packages" aria-label="Search">
                    <button class="btn btn-outline-primary" type="submit">Search</button>
                </form>
            </div>
            <div class="col-md-6">
                <select class="form-select" aria-label="Sort packages">
                    <option selected>Sort by</option>
                    <option value="1">Price: Low to High</option>
                    <option value="2">Price: High to Low</option>
                    <option value="3">Duration: Short to Long</option>
                    <option value="4">Duration: Long to Short</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card package-card">
                    <img src="img/bali.png" class="card-img-top" alt="Bali Package">
                    <div class="card-body">
                        <h5 class="card-title">Bali Bliss</h5>
                        <p class="card-text">7 days of tropical paradise in Bali, Indonesia.</p>
                        <p class="card-text"><strong>Price: $999</strong></p>
                        <a href="payment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card package-card">
                    <img src="img/paris.png" class="card-img-top" alt="Paris Package">
                    <div class="card-body">
                        <h5 class="card-title">Paris Romance</h5>
                        <p class="card-text">5 days in the City of Love, France.</p>
                        <p class="card-text"><strong>Price: $1299</strong></p>
                        <a href="payment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card package-card">
                    <img src="img/newyork.png" class="card-img-top" alt="New York Package">
                    <div class="card-body">
                        <h5 class="card-title">New York Adventure</h5>
                        <p class="card-text">6 days exploring the Big Apple, USA.</p>
                        <p class="card-text"><strong>Price: $1499</strong></p>
                        <a href="payment.php" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <!-- Add more package cards here -->
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </main>

    <?php include 'footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>