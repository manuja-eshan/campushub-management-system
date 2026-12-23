<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Gallery</title>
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
    <header class="py-5 bg-success text-white text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Photo Gallery</h1>
            <p>Memories From Our Events & Activities</p>
        </div>
    </header>
    <!-- Header Section -->

    <!-- Gallery -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4" id="galleryContainer">
                <div class="col-lg-3 col-md-4 col-sm-6 text-center" style="justify-content: center; align-items: center;">
                    <img src="assets/images/notFound.png" class="img-fluid" />
                    <p class="text-muted">Images not found</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Gallery -->

    <!-- Include Footer -->
    <?php include 'layouts/footer.php'; ?>
    <!-- Include Footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/index-gallery.js"></script>
</body>

</html>