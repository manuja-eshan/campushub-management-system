<?php
session_start();
if (isset($_SESSION["admin"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Media | CampusHub</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <h2 class="mb-4">Manage Media</h2>

                    <!-- Upload Section -->
                    <div class="card shadow mb-4">
                        <div class="card-header bg-success text-white">Upload New Image For Gallery</div>
                        <div class="card-body">
                            <div class="row g-2" style="justify-content: center; align-items: center;">
                                <div class="col-md-4">
                                    <input type="file" id="galleryImage" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-warning w-100 text-white fw-bold" onclick="uploadImage();"><i class="bi bi-upload"></i> Upload</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Upload Section -->

                    <!-- Media Gallery Section -->
                    <div class="row" id="galleryContainer" style="justify-content: center; align-items: center;">
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card shadow h-100 text-center">
                                <img src="assets/images/notFound.png" class="card-img-top">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Not Found Images</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Media Gallery Section -->
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
        <script src="assets/js/manage-gallery.js"></script>
    </body>

    </html>
<?php
} else {
    include 'layouts/404.php';
}
?>