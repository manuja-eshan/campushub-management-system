<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Announcements</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="assets/css/admin.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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

                    <!-- Add Announcement Section -->
                    <h2 class="mb-4">Manage Announcements</h2>

                    <div class="card shadow mb-4">
                        <div class="card-header bg-success text-white">Add New Announcement</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" id="title" class="form-control" placeholder="Enter Title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" id="eventTypeSelect">
                                    <option value="0">Select Category Type</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="date" id="date" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="description"rows="5"></textarea>
                            </div>
                            <button type="button" class="btn btn-warning fw-bold text-white" onclick="publishAnnouncement();"><i class="bi bi-plus-circle"></i> Publish Announcement</button>
                        </div>
                    </div>
                    <!-- Add Announcement Section -->

                    <!-- Published Announcements Table -->
                    <div class="card shadow">
                        <div class="card-header bg-success text-white">Published Announcements</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr class="text-center">
                                            <td colspan="5">No announcements found</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Published Announcements Table -->
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/manage-announcements.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>