<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Reviews and Ratings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .star-rating {
            color: #ffc107;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>


    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1>Reviews and Ratings</h1>
            <p>See what our customers have to say about their experiences</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Overall Rating</h2>
                <div class="display-4">
                    <span class="star-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </span>
                    4.5/5
                </div>
                <p>Based on 1,234 reviews</p>
            </div>
            <div class="col-md-6">
                <h2>Write a Review</h2>
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reviewModal">Submit Your Review</a>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-8">
                <h3 class="mb-4">Recent Reviews</h3>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Amazing Experience in Bali</h5>
                        <div class="star-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="card-text">The Bali Bliss package exceeded our expectations. The accommodations were fantastic, and the tour guides were knowledgeable and friendly. We'll definitely book with TravelEase again!</p>
                        <p class="card-text"><small class="text-muted">By John D. - 2 days ago</small></p>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Paris Romance Package</h5>
                        <div class="star-rating mb-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <p class="card-text">Our trip to Paris was magical. The hotel was in a perfect location, and the included activities were great. The only reason for 4 stars instead of 5 is that we wished we had more free time to explore on our own.</p>
                        <p class="card-text"><small class="text-muted">By Sarah M. - 1 week ago</small></p>
                    </div>
                </div>
                <!-- Add more review cards here -->
            </div>
            <div class="col-md-4">
                <h3 class="mb-4">Rating Breakdown</h3>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>5 Stars</span>
                        <div class="progress" style="width: 70%;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span>75%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>4 Stars</span>
                        <div class="progress" style="width: 70%;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 20%;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span>20%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>3 Stars</span>
                        <div class="progress" style="width: 70%;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 3%;" aria-valuenow="3" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span>3%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>2 Stars</span>
                        <div class="progress" style="width: 70%;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 1%;" aria-valuenow="1" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span>1%</span>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>1 Star</span>
                        <div class="progress" style="width: 70%;">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: 1%;" aria-valuenow="1" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span>1%</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Review Modal -->
    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewModalLabel">Write a Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="reviewTitle" class="form-label">Review Title</label>
                            <input type="text" class="form-control" id="reviewTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="reviewRating" class="form-label">Rating</label>
                            <select class="form-select" id="reviewRating" required>
                                <option value="">Select a rating</option>
                                <option value="5">5 Stars</option>
                                <option value="4">4 Stars</option>
                                <option value="3">3 Stars</option>
                                <option value="2">2 Stars</option>
                                <option value="1">1 Star</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="reviewText" class="form-label">Your Review</label>
                            <textarea class="form-control" id="reviewText" rows="3" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Submit Review</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>