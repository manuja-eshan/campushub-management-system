<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Events</title>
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
            <h1 class="display-4 fw-bold">Upcoming Events</h1>
            <p>Explore Workshops, Competitions and Activities</p>
        </div>
    </header>
    <!-- Header Section -->

    <!-- Search and Filter Section -->
    <section class="py-4 bg-light">
        <div class="container">
            <div class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search events by name..." id="searchInput">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-warning w-100 text-white fw-bold rounded-4" onclick="searchEvents();">Search</button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container text-center" id="filterContainers">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <button class="btn btn-outline-success">All</button>
                <button class="btn btn-outline-success">Sports</button>
                <button class="btn btn-outline-success">Coding</button>
                <button class="btn btn-outline-success">Workshops</button>
                <button class="btn btn-outline-success">Competitions</button>
            </div>
        </div>
    </section>
    <!-- Search and Filter Section -->

    <!-- Upcoming Events Section-->
    <section class="pb-5">
        <div class="container">
            <div class="row g-4" id="eventsContainer">
                <h3>Not events found</h3>
            </div>

            <nav class="mt-5">
                <ul class="pagination justify-content-center" id="paginationContainer">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </section>
    <!-- Upcoming Events Section-->

    <!-- Include Footer -->
    <?php include 'layouts/footer.php'; ?>
    <!-- Include Footer -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/search-events.js"></script>
</body>

</html>