<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Register</title>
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

    <!-- Register Form Section -->
    <section class="register-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-7">
                    <div class="card shadow border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="text-center mb-4 fw-bold">User Registration</h2>

                            <form id="registerForm">
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" id="fname" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" id="lname" class="form-control" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" id="email" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" id="mobile" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Institution</label>
                                    <select id="institutionSelect" class="form-select" aria-label="Default select example">
                                        <option value="0">Select Institution</option>
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" id="password" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password" id="confirmPassword" class="form-control" required>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-success w-100 fw-bold" onclick="registerUser();">
                                    Register
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                Already have an account? <a href="login.php">Login Here</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Register Form Section -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/load-institutions.js"></script>
    <script src="assets/js/user-register.js"></script>
</body>

</html>