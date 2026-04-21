<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelEase - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">TravelEase</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                        <a class="nav-link" href="index2.php">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link active" href="#" onclick="showSection('generalInfo')">
                                General Info
                            </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('packages')">
                                Manage Packages
                            </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('feedback')">
                                Contact Feedback
                            </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('offers')">
                                Manage Offers
                            </a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('users')">
                                User Management
                            </a>
                    </li>
                    
                    
                </ul>
            </div>
        </div>
    </nav>
    <header class="bg-primary text-white py-5">
        <div class="container text-center">
            <h1>TravelEase Admin Panel</h1>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <main class="col-md-10 ms-sm-auto px-md-4 py-4">
                <section id="generalInfo">
                    <h2>Edit General Information</h2>
                    <form id="generalInfoForm">
                        <div class="mb-3">
                            <label for="companyAddress" class="form-label">Company Address</label>
                            <input type="text" class="form-control" id="companyAddress" value="123 Travel Street, City, Country">
                        </div>
                        <div class="mb-3">
                            <label for="phoneNumber" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phoneNumber" value="+1 (123) 456-7890">
                        </div>
                        <div class="mb-3">
                            <label for="emailAddress" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="emailAddress" value="info@travelease.com">
                        </div>
                        <button type="submit" class="btn btn-primary">Update General Information</button>
                    </form>
                </section>

                <section id="packages" style="display: none;">
                    <h2>Manage Packages</h2>
                    <div id="packageList">
                        <!-- Package cards will be dynamically added here -->
                    </div>
                    <button type="button" class="btn btn-success mt-3" onclick="addPackage()">Add New Package</button>
                </section>

                <section id="offers" style="display: none;">
                    <h2>Manage Offers</h2>
                    <div id="offerList">
                        <!-- Offer cards will be dynamically added here -->
                    </div>
                    <button type="button" class="btn btn-success mt-3" onclick="addOffer()">Add New Offer</button>
                </section>

                <section id="feedback" style="display: none;">
                    <h2>Contact Feedback</h2>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="feedbackList">
                            <!-- Feedback entries will be dynamically added here -->
                        </tbody>
                    </table>
                </section>

                <section id="users" style="display: none;">
                    <h2>User Management</h2>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="userList">
                            <!-- User entries will be dynamically added here -->
                        </tbody>
                    </table>
                </section>
            </main>
        </div>
    </div>

    <!-- Package Modal -->
    <div class="modal fade" id="packageModal" tabindex="-1" aria-labelledby="packageModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="packageModalLabel">Edit Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="packageForm">
                        <input type="hidden" id="packageId">
                        <div class="mb-3">
                            <label for="packageName" class="form-label">Package Name</label>
                            <input type="text" class="form-control" id="packageName" required>
                        </div>
                        <div class="mb-3">
                            <label for="packageDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="packageDescription" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="packagePrice" class="form-label">Price</label>
                            <input type="number" class="form-control" id="packagePrice" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="savePackage()">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Offer Modal -->
    <div class="modal fade" id="offerModal" tabindex="-1" aria-labelledby="offerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="offerModalLabel">Edit Offer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="offerForm">
                        <input type="hidden" id="offerId">
                        <div class="mb-3">
                            <label for="offerTitle" class="form-label">Offer Title</label>
                            <input type="text" class="form-control" id="offerTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="offerDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="offerDescription" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="offerCode" class="form-label">Offer Code</label>
                            <input type="text" class="form-control" id="offerCode" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveOffer()">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dummy data
        let packages = [
            { id: 1, name: "Bali Bliss", description: "7 days of tropical paradise in Bali, Indonesia.", price: 999 },
            { id: 2, name: "Paris Romance", description: "5 days in the City of Love, France.", price: 1299 }
        ];

        let offers = [
            { id: 1, title: "Early Bird Discount", description: "Book your summer vacation now and get 20% off!", code: "EARLY20" },
            { id: 2, title: "Last Minute Deals", description: "Up to 30% off on select packages for next week!", code: "LASTMIN30" }
        ];

        let feedback = [
            { name: "John Doe", email: "john@example.com", subject: "Great Experience", message: "I had an amazing time on my trip!", date: "2023-05-01" },
            { name: "Jane Smith", email: "jane@example.com", subject: "Question about booking", message: "I need help with my reservation.", date: "2023-05-02" }
        ];

        let users = [
            { name: "Admin User", email: "admin@travelease.com", role: "admin" },
            { name: "Regular User", email: "user@example.com", role: "user" }
        ];

        function showSection(sectionId) {
            document.querySelectorAll('main > section').forEach(section => {
                section.style.display = 'none';
            });
            document.getElementById(sectionId).style.display = 'block';
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        // General Info Form
        document.getElementById('generalInfoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('General information updated successfully!');
        });

        // Package functions
        function displayPackages() {
            const packageList = document.getElementById('packageList');
            packageList.innerHTML = '';
            packages.forEach(pkg => {
                packageList.innerHTML += `
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">${pkg.name}</h5>
                            <p class="card-text">${pkg.description}</p>
                            <p class="card-text"><strong>Price: $${pkg.price}</strong></p>
                            <button class="btn btn-primary" onclick="editPackage(${pkg.id})">Edit</button>
                            <button class="btn btn-danger" onclick="deletePackage(${pkg.id})">Delete</button>
                        </div>
                    </div>
                `;
            });
        }

        function addPackage() {
            document.getElementById('packageId').value = '';
            document.getElementById('packageName').value = '';
            document.getElementById('packageDescription').value = '';
            document.getElementById('packagePrice').value = '';
            new bootstrap.Modal(document.getElementById('packageModal')).show();
        }

        function editPackage(id) {
            const pkg = packages.find(p => p.id === id);
            document.getElementById('packageId').value = pkg.id;
            document.getElementById('packageName').value = pkg.name;
            document.getElementById('packageDescription').value = pkg.description;
            document.getElementById('packagePrice').value = pkg.price;
            new bootstrap.Modal(document.getElementById('packageModal')).show();
        }

        function savePackage() {
            const id = document.getElementById('packageId').value;
            const name = document.getElementById('packageName').value;
            const description = document.getElementById('packageDescription').value;
            const price = document.getElementById('packagePrice').value;

            if (id) {
                const index = packages.findIndex(p => p.id == id);
                packages[index] = { id: parseInt(id), name, description, price: parseInt(price) };
            } else {
                const newId = Math.max(...packages.map(p => p.id)) + 1;
                packages.push({ id: newId, name, description, price: parseInt(price) });
            }

            displayPackages();
            bootstrap.Modal.getInstance(document.getElementById('packageModal')).hide();
        }

        function deletePackage(id) {
            if (confirm('Are you sure you want to delete this package?')) {
                packages = packages.filter(p => p.id !== id);
                displayPackages();
            }
        }

        // Offer functions
        function displayOffers() {
            const offerList = document.getElementById('offerList');
            offerList.innerHTML = '';
            offers.forEach(offer => {
                offerList.innerHTML += `
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">${offer.title}</h5>
                            <p class="card-text">${offer.description}</p>
                            <p class="card-text"><strong>Code: ${offer.code}</strong></p>
                            <button class="btn btn-primary" onclick="editOffer(${offer.id})">Edit</button>
                            <button class="btn btn-danger" onclick="deleteOffer(${offer.id})">Delete</button>
                        </div>
                    </div>
                `;
            });
        }

        function addOffer() {
            document.getElementById('offerId').value = '';
            document.getElementById('offerTitle').value = '';
            document.getElementById('offerDescription').value = '';
            document.getElementById('offerCode').value = '';
            new bootstrap.Modal(document.getElementById('offerModal')).show();
        }

        function editOffer(id) {
            const offer = offers.find(o => o.id === id);
            document.getElementById('offerId').value = offer.id;
            document.getElementById('offerTitle').value = offer.title;
            document.getElementById('offerDescription').value = offer.description;
            document.getElementById('offerCode').value = offer.code;
            new bootstrap.Modal(document.getElementById('offerModal')).show();
        }

        function saveOffer() {
            const id = document.getElementById('offerId').value;
            const title = document.getElementById('offerTitle').value;
            const description = document.getElementById('offerDescription').value;
            const code = document.getElementById('offerCode').value;

            if (id) {
                const index = offers.findIndex(o => o.id == id);
                offers[index] = { id: parseInt(id), title, description, code };
            } else {
                const newId = Math.max(...offers.map(o => o.id)) + 1;
                offers.push({ id: newId, title, description, code });
            }

            displayOffers();
            bootstrap.Modal.getInstance(document.getElementById('offerModal')).hide();
        }

        function deleteOffer(id) {
            if (confirm('Are you sure you want to delete this offer?')) {
                offers = offers.filter(o => o.id !== id);
                displayOffers();
            }
        }

        // Feedback functions
        function displayFeedback() {
            const feedbackList = document.getElementById('feedbackList');
            feedbackList.innerHTML = '';
            feedback.forEach(entry => {
                feedbackList.innerHTML += `
                    <tr>
                        <td>${entry.name}</td>
                        <td>${entry.email}</td>
                        <td>${entry.subject}</td>
                        <td>${entry.message}</td>
                        <td>${entry.date}</td>
                    </tr>
                `;
            });
        }

        // User management functions
        function displayUsers() {
            const userList = document.getElementById('userList');
            userList.innerHTML = '';
            users.forEach(user => {
                userList.innerHTML += `
                    <tr>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${user.role}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="toggleUserRole('${user.email}')">
                                ${user.role === 'admin' ? 'Make User' : 'Make Admin'}
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        function toggleUserRole(email) {
            const user = users.find(u => u.email === email);
            if (user) {
                user.role = user.role === 'admin' ? 'user' : 'admin';
                displayUsers();
            }
        }

        // Initialize displays
        displayPackages();
        displayOffers();
        displayFeedback();
        displayUsers();
    </script>
</body>
</html>