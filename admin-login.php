<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body>

    <!-- Navbar Section -->
    <nav class="navbar-dark bg-success shadow-sm sticky-top" style="padding: 10px;">
        <div class="container">
            <a href="admin-login.php"><img src="assets/images/logu.png" width="40" height="40" class="me-2 rounded-circle"></a>
            <a class="navbar-brand fw-bold fs-5" href="admin-login.php">CampusHub</a>
        </div>
    </nav>
    <!-- Navbar Section -->

    <!-- Login Form Section -->
    <section class="login-section py-5">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-12 col-md-8 col-lg-5">
                    <div class="card shadow border-0">
                        <div class="card-body p-5">
                            <h2 class="text-center mb-4 fw-bold">Admin Login</h2>

                            <form>
                                <div class="mb-3">
                                    <label for="userName" class="form-label">User Name</label>
                                    <input type="text" id="userName" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" class="form-control" required>
                                </div>

                                <button type="button" onclick="adminLogin();" class="btn btn-success w-100 fw-bold">Login</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Login Form Section -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/admin-login.js"></script>
</body>

</html>