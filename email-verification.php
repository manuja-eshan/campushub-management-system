<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body>

    <!-- Navbar Section -->
    <nav class="navbar-dark bg-success shadow-sm sticky-top" style="padding: 10px;">
        <div class="container">
            <a href="index.php"><img src="assets/images/logu.png" width="40" height="40" class="me-2 rounded-circle"></a>
            <a class="navbar-brand fw-bold fs-5" href="index.php">CampusHub</a>
        </div>
    </nav>
    <!-- Navbar Section -->

    <section class="email-verification-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Email Verification Form Section -->
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="card shadow border-0">
                        <div class="card-body p-5">
                            <h2 class="text-center mb-4 fw-bold">Email Verification</h2>
                            <form>
                                <div class="mb-3">
                                    <label for="verificationCode" class="form-label">Verification Code</label>
                                    <input type="number" id="verificationCode" class="form-control" required>
                                </div>
                                <button type="button" class="btn btn-success w-100 fw-bold" onclick="verifyEmail();">Verify Email</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Email Verification Form Section -->
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/email-verification.js"></script>
</body>

</html>