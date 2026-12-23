<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p>We'd love to hear from you</p>
        </div>
    </header>
    <!-- Header Section -->

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- User Contact Section -->
                <div class="col-12 col-lg-7">
                    <div class="card shadow border-0 h-100">
                        <div class="card-body p-4">
                            <h3 class="mb-4 fw-bold">Send Message</h3>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Message</label>
                                    <textarea class="form-control" rows="5" id="message"></textarea>
                                </div>
                                <button type="button" class="btn btn-success w-100 fw-bold" onclick="sendMessage();">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- User Contact Section -->

                <!-- Contact Info Section -->
                <div class="col-12 col-lg-5">
                    <div class="card shadow border-0 h-100">
                        <div class="card-body p-4">
                            <h3 class="fw-bold">Contact Information</h3>
                            <hr>
                            <p><i class="fas fa-map-marker-alt text-primary me-2"></i> CampusHub, Badulla</p>
                            <p><i class="fas fa-phone text-primary me-2"></i> +94 76 998 4671</p>
                            <p><i class="fas fa-envelope text-primary me-2"></i> info@campushub.com</p>
                            <hr>
                            <h5>Follow Us</h5>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-primary"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="btn btn-danger"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="btn btn-info text-white"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact Info Section -->
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section>
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7920.02872921611!2d81.05498904033676!3d7.007590971975052!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae489e20a83e96f%3A0xff4942b4be3a59b2!2sMedapathana!5e0!3m2!1sen!2slk!4v1781493460293!5m2!1sen!2slk" width="100%" height="400" style="border:0;"
            allowfullscreen="" loading="lazy">
        </iframe>
    </section>
    <!-- Map Section -->

    <!-- Include Footer -->
    <?php include 'layouts/footer.php'; ?>
    <!-- Include Footer -->
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/contact.js"></script>
</body>

</html>