<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to TravelEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>

    <header class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1>Welcome to TravelEase</h1>
            <p>Your gateway to the best travel experiences</p>
            <a href="login.php" class="btn btn-light btn-lg">Login</a>
            <a href="register.php" class="btn btn-outline-light btn-lg">Sign Up</a>
        </div>
    </header>

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/city.png" class="d-block w-100" alt="Beautiful Destination">
            </div>
            <div class="carousel-item">
                <img src="img/greece.png" class="d-block w-100" alt="Adventure Travel">
            </div>
            <div class="carousel-item">
                <img src="img/beach.png" class="d-block w-100" alt="Luxury Resorts">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <main class="container my-5">
        <section class="text-center mb-5">
            <h2>Why Choose TravelEase?</h2>
            <p>Explore amazing destinations, read real reviews, and book unforgettable experiences.</p>
        </section>
        
        <div class="row text-center">
            <div class="col-md-4">
                <i class="fas fa-map-marked-alt fa-3x text-primary"></i>
                <h4 class="mt-3">Explore Destinations</h4>
                <p>Discover top-rated travel packages and hidden gems around the world.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-star fa-3x text-warning"></i>
                <h4 class="mt-3">Read Reviews</h4>
                <p>See what travelers say about their experiences before you book.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-user-plus fa-3x text-success"></i>
                <h4 class="mt-3">Join Us</h4>
                <p>Sign up today to unlock exclusive deals and personalized recommendations.</p>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <p>&copy; 2025 TravelEase. All rights reserved. <a href="login.php" class="text-light">Login</a> or <a href="register.php" class="text-light">Sign Up</a> to get started.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
