<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Students | CampusHub</title>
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
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2>Manage Students</h2>
                        <!-- Button with toggle for Add Student Modal -->
                        <button class="btn btn-warning text-white fw-bold" data-bs-toggle="modal" data-bs-target="#studentModal">
                            <i class="bi bi-person-gear"></i> Update Status
                        </button>
                        <!-- Button with toggle for Add Student Modal -->
                    </div>

                    <!-- Search Bar -->
                    <div class="card shadow mb-4" style="justify-content: center; align-items: center;">
                        <div class="card-body col-md-5 d-flex gap-2">
                            <input type="email" id="searchInput" class="form-control" placeholder="Search Student in email...">
                            <div>
                                <button type="button" class="btn btn-warning text-white fw-bold" onclick="searchStudents();">Search</button>
                            </div>
                        </div>
                    </div>
                    <!-- Search Bar -->

                    <!-- Student Table -->
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-success">
                                        <tr class="text-center">
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr>
                                            <td colspan="5" class="text-center">No students found. Please search for a student.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- Student Table -->
                </main>
            </div>
        </div>

        <!-- Toggle Segment for Add Student-->
        <div class="modal fade" id="studentModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Student Status</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="number" id="studentId" class="form-control mb-3" placeholder="Student Id">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success" onclick="updateStudentStatus();">Update Status</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Toggle Segment for Add Student-->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/manage-students.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>