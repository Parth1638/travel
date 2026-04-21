<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1>About TravelEase</h1>
            <p>Your Ultimate Travel Companion</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <h2>Our Story</h2>
                <p id="aboutStory">TravelEase was founded in 2010 with a simple mission: to make travel accessible, enjoyable, and memorable for everyone. Our team of passionate travelers and industry experts work tirelessly to curate the best experiences for our customers.</p>
                <p id="aboutMission">Over the years, we've helped thousands of travelers explore new destinations, create lasting memories, and broaden their horizons through travel.</p>
            </div>
            <div class="col-md-6">
                <img src="img/about-us.jpg" alt="TravelEase Team" class="img-fluid rounded">
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-4">
                <h3><i class="fas fa-globe me-2"></i>Our Mission</h3>
                <p id="missionStatement">To inspire and empower people to explore the world, one journey at a time.</p>
            </div>
            <div class="col-md-4">
                <h3><i class="fas fa-handshake me-2"></i>Our Values</h3>
                <ul id="valuesList">
                    <li>Customer-first approach</li>
                    <li>Sustainability and responsible travel</li>
                    <li>Continuous innovation</li>
                    <li>Passion for exploration</li>
                </ul>
            </div>
            <div class="col-md-4">
                <h3><i class="fas fa-users me-2"></i>Our Team</h3>
                <p id="teamDescription">Our diverse team of travel enthusiasts brings a wealth of knowledge and experience to ensure your trips are nothing short of extraordinary.</p>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>