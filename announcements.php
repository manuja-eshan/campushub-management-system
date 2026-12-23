<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body>
    <!-- Include Nav Bar -->
    <?php include 'layouts/navbar.php'; ?>
    <!-- Include Nav Bar -->

    <!-- Header Section -->
    <header class="py-5 bg-success text-white text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Announcements</h1>
            <p>Latest Updates & Notifications</p>
        </div>
    </header>
    <!-- Header Section -->

    <!-- Announcements Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4" id="announcementList">
                <h4>No Announcements Available</h4>
            </div>
            <!-- Announcements Section -->

            <!-- Notice Board Section -->
            <div class="mt-5">
                <h2 class="mb-4"><i class="bi bi-clipboard-data"></i> Notice Board</h2>
                <div class="list-group shadow-sm" id="noticeBoardList">
                    <h4>No Notices Available</h4>
                </div>
            </div>
        </div>
        <!-- Notice Board Section -->
    </section>

    <!-- Include Footer -->
    <?php include 'layouts/footer.php'; ?>
    <!-- Include Footer -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/index-announcements.js"></script>
</body>

</html>