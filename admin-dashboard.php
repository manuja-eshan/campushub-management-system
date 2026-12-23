<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CampusHub Admin Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link rel="icon" href="assets/images/icon.svg">
    </head>

    <body>

        <!-- Include Admin Navbar -->
        <?php include 'layouts/admin-navbar.php'; ?>
        <!-- Include Admin Navbar -->

        <div class="container-fluid">
            <div class="row">
                <!-- Include the sidebar -->
                <?php include 'layouts/sidebar.php'; ?>
                <!-- Include the sidebar -->

                <!-- Main Content Area -->
                <div class="col-lg-10 p-4">
                    <h2 class="mb-4">Dashboard Overview</h2>

                    <!-- Dashboard Cards -->
                    <div class="row g-3">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card text-center shadow p-3">
                                <h2 id="studentCount">0</h2>
                                <p class="mb-0">Students</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card text-center shadow p-3">
                                <h2 id="eventCount">0</h2>
                                <p class="mb-0">Events</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card text-center shadow p-3">
                                <h2 id="registrationCount">0</h2>
                                <p class="mb-0">Registrations</p>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="card text-center shadow p-3">
                                <h2 id="galleryCount">0</h2>
                                <p class="mb-0">Gallery</p>
                            </div>
                        </div>
                    </div>
                    <!-- Dashboard Cards -->

                    <!-- Recent Registrations Table -->
                    <div class="card shadow mt-4">
                        <div class="card-body">
                            <h4 class="mb-3">Today Registrations</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class = "text-center">
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Event</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Recent Registrations Table -->
                </div>
                <!-- Main Content Area -->
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/admin-dashboard.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>