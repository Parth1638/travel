<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Your Ultimate Travel Companion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .hero {
            background-image: url('img/main.png');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .hero-content {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 2rem;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <header class="hero">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Book amazing travel packages and create unforgettable memories</p>
            <a href="packages.php" class="btn btn-primary btn-lg">Explore Packages</a>
        </div>
    </header>

    <main class="container my-5">
        <section class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="img/beach.png" class="card-img-top" alt="Beach Package">
                    <div class="card-body">
                        <h5 class="card-title">Beach Getaways</h5>
                        <p class="card-text">Relax on pristine beaches and soak up the sun.</p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="img/mountain.png" class="card-img-top" alt="Mountain Package">
                    <div class="card-body">
                        <h5 class="card-title">Mountain Escapes</h5>
                        <p class="card-text">Explore breathtaking mountain landscapes and hiking trails.</p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="img/city.png" class="card-img-top" alt="City Package">
                    <div class="card-body">
                        <h5 class="card-title">City Adventures</h5>
                        <p class="card-text">Discover vibrant cultures in exciting urban destinations.</p>
                        <a href="packages.php" class="btn btn-primary">View Packages</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="my-5">
            <h2 class="text-center mb-4">Why Choose TravelEase?</h2>
            <div class="row">
                <div class="col-md-4 text-center">
                    <i class="fas fa-globe fa-3x mb-3 text-primary"></i>
                    <h4>Wide Range of Destinations</h4>
                    <p>Explore hundreds of exciting locations worldwide.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-dollar-sign fa-3x mb-3 text-primary"></i>
                    <h4>Best Price Guarantee</h4>
                    <p>We offer competitive prices and regular discounts.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-headset fa-3x mb-3 text-primary"></i>
                    <h4>24/7 Customer Support</h4>
                    <p>Our team is always ready to assist you.</p>
                </div>
            </div>
        </section>
    </main>

<?php include 'footer.php'; ?>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>