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
                    <h2 class="mb-4">Manage Messages</h2>
                    <!-- Recent Messages Table -->
                    <div class="card shadow mt-4">
                        <div class="card-body">
                            <h4 class="mb-3">Today Messages</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Message</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr>
                                            <td colspan="5" class="text-center">No messages found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Recent Messages Table -->
                </div>
                <!-- Main Content Area -->
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/manage-messages.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>