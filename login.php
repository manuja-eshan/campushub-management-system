<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body>
    <!--login_box-->
    <!--If check remember me set values input fields-->
    <?php
    $email = "";
    $password = "";
    //if have cookies email set variable
    if (isset($_COOKIE["email"])) {
        $email = $_COOKIE["email"];
    }
    //if have cookie password set variable
    if (isset($_COOKIE["password"])) {
        $password = $_COOKIE["password"];
    }
    ?>

    <!-- Navbar Section -->
    <nav class="navbar-dark bg-success shadow-sm sticky-top" style="padding: 10px;">
        <div class="container">
            <a href="index.php"><img src="assets/images/logu.png" width="40" height="40" class="me-2 rounded-circle"></a>
            <a class="navbar-brand fw-bold fs-5" href="index.php">CampusHub</a>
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
                            <h2 class="text-center mb-4 fw-bold">Login</h2>

                            <form>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" id="email" class="form-control" value="<?php echo $email; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" class="form-control" value="<?php echo $password; ?>" required>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">Remember Me</label>
                                </div>

                                <button type="button" class="btn btn-success w-100 fw-bold" onclick="userLogin();">Login</button>
                            </form>
                            <div class="text-center mt-2">
                                Don't have an account? <a href="register.php">Register</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Login Form Section -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/user-login.js"></script>
</body>

</html>