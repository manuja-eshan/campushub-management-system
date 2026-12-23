<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub | My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" href="assets/images/icon.svg">
</head>

<body class="bg-light">

    <!-- Include Nav Bar -->
    <?php include 'layouts/navbar.php'; ?>
    <!-- Include Nav Bar -->

    <!-- Profile Section -->

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <div class="row">

                            <!-- Profile Image Segment -->
                            <div class="col-lg-4 text-center mb-4">
                                <img src="assets/images/userProfile.png"
                                    class="img-fluid rounded-circle profile-img"
                                    alt="Profile Image">

                                <h4 class="mt-1">
                                    <span id="fullName"></span>
                                </h4>
                            </div>
                            <!-- Profile Image Segment -->

                            <!-- Profile Details Segment -->
                            <div class="col-lg-8">
                                <h3 class="mb-4 fw-bold">My Profile</h3>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" id="fname" class="form-control" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" id="lname" class="form-control" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" id="email" class="form-control" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="text" id="mobile" class="form-control" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Institution</label>
                                        <input type="text" id="institution" class="form-control" disabled>
                                    </div>
                                </div>
                                <button id="editBtn" class="btn btn-warning text-white fw-bold" onclick="enableEdit();">Edit Profile</button>
                                <button id="saveBtn" class="btn btn-success fw-bold d-none" onclick="updateProfile();">Save Changes</button>
                            </div>
                            <!-- Profile Details Segment -->

                        </div>

                        <hr class="my-4">

                        <!-- Change Password Segment -->

                        <h4 class="mb-3 fw-bold">Change Password</h4>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <input type="password" id="currentPassword" class="form-control" placeholder="Current Password">
                            </div>

                            <div class="col-md-4 mb-3">
                                <input type="password" id="newPassword" class="form-control" placeholder="New Password">
                            </div>

                            <div class="col-md-4 mb-3">
                                <input type="password" id="confirmPassword" class="form-control" placeholder="Confirm Password">
                            </div>
                        </div>

                        <button type="button" class="btn btn-warning text-white fw-bold" onclick="changePassword();"> Change Password </button>
                        <hr class="my-4">

                        <!-- Logout -->

                        <button type="button" class="btn btn-danger fw-bold" onclick="logout();"> Logout </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
    <script src="assets/js/user-profile.js"></script>

</body>

</html>