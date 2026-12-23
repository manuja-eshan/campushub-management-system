<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body>
    <!-- Include Nav Bar -->
    <?php include 'layouts/navbar.php'; ?>
    <!-- Include Nav Bar -->

    <!-- Header Section -->
    <header class="header py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold">Welcome To CampusHub</h1>
                    <p class="lead text-muted mt-3">Manage student events, workshops and activities in one centralized place.</p>
                    <a href="register.php" class="btn btn-success btn-lg mt-3 fw-bold">Join Now</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://www.ticketleap.au/wp-content/uploads/2024/01/62a8e9a50f19b73012512a91_college-students-hanging-out-on-campus.jpg"
                        class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </header>
    <!-- Header Section -->

    <!-- Stats Section -->
    <section class="py-5 bg-warning text-white">
        <div class="container" id="statusContainer">
            <div class="row g-4 text-center" >
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">0</h2>
                    <p class="mb-0 fw-bold">Students</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">0</h2>
                    <p class="mb-0 fw-bold">Events</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">0</h2>
                    <p class="mb-0 fw-bold">Institutions</p>
                </div>
                <div class="col-6 col-md-3">
                    <h2 class="fw-bold">0</h2>
                    <p class="mb-0 fw-bold">Registrations</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Stats Section -->
    
    <!-- Upcoming Events Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Upcoming Events</h2>
            <div class="row g-4" id="upcomingEventsContainer">
                <h3 class="text-center">No upcoming events found</h3>
            </div>
        </div>
    </section>
    <!-- Upcoming Events Section -->

    <!-- Include Footer -->
    <?php include 'layouts/footer.php'; ?>
    <!-- Include Footer -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/index.js"></script>
</body>

</html>