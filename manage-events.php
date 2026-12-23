<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Events | CampusHub</title>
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
                    <h2 class="mb-4">Manage Events</h2>

                    <!-- Add New Institution Section -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-success text-white">Add New Institution</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Institution Name</label>
                                    <input type="text" id="institutionName" class="form-control" placeholder="Enter institution name">
                                </div>
                            </div>
                            <button type="button" class="btn btn-danger fw-bold text-white" onclick="saveInstitution();"><i class="bi bi-save"></i> Save Institution</button>
                        </div>
                    </div>
                    <!-- Add New Institution Section -->

                    <!-- Add New Event Section -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-success text-white">Add New Event</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Event Name</label>
                                    <input type="text" id="eventName" class="form-control" placeholder="Enter event name">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Event Type</label>
                                    <select class="form-select" id="eventTypeSelect">
                                        <option value="0">Select Event Type</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Event Date</label>
                                    <input type="date" id="eventDate" class="form-control">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Event Time</label>
                                    <input type="time" id="eventTime" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Venue</label>
                                <input type="text" id="eventVenue" class="form-control" placeholder="Enter venue">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="eventDescription" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Event Image</label>
                                <input type="file" id="eventImage" class="form-control">
                            </div>
                            <button type="button" class="btn btn-warning fw-bold text-white" onclick="saveEvent();"><i class="bi bi-save"></i> Save Event</button>
                        </div>
                    </div>
                    <!-- Add New Event Section -->

                    <div class="card shadow">
                        <div class="card-header bg-success text-white">Event List</div>
                        <div class="card-body">
                            <!-- Event List Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Event Name</th>
                                            <th>Date</th>
                                            <th>Venue</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr>
                                            <td>1</td>
                                            <td>Hackathon 2026</td>
                                            <td>2026-08-15</td>
                                            <td>Main Hall</td>
                                            <td class="text-center">
                                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Event List Table -->
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/manage-institution.js"></script>
        <script src="assets/js/manage-events.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>