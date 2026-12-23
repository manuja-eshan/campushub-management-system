<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Registrations | CampusHub</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="assets/css/admin.css">
        <link rel="icon" href="assets/images/icon.svg">
    </head>

    <body>

        <!-- Include Admin Navbar -->
        <?php include 'layouts/admin-navbar.php'; ?>
        <!-- Include Admin Navbar -->

        <div class="container-fluid">
            <div class="row flex-nowrap">
                <!-- Include the sidebar -->
                <?php include 'layouts/sidebar.php'; ?>
                <!-- Include the sidebar -->

                <main class="col p-4">
                    <h2 class="mb-4">Manage Registrations</h2>

                    <!-- Search Bar Section -->
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="email" id="searchInput" class="form-control" placeholder="Search Student in Email...">
                                </div>
                                <div class="col-md-6">
                                    <select class="form-select" id="eventSelect">
                                        <option value="0">Select Event</option>
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-center">
                                    <button type="button" class="btn btn-warning btn-sm text-white fw-bold col-4" onclick="searchRegistrations();"><i class="bi bi-search"></i> Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Search Bar Section -->

                    <div class="card shadow">
                        <div class="card-header bg-success text-white">Registration List</div>
                        <div class="card-body">
                            <!-- Registration Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Student Name</th>
                                            <th>Email</th>
                                            <th>Event</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr class="text-center">
                                            <td colspan="6" class="text-center">No registrations found</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Registration Table -->
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/load-events.js"></script>
        <script src="assets/js/manage-registrations.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>