<div class="col-lg-2 offcanvas-lg offcanvas-start bg-success text-white min-vh-100 p-3" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>
    <div class="offcanvas-body flex-column">
        <h3 class="text-center py-3 d-none d-lg-block"><a href="admin-dashboard.php">
                <img src="assets/images/logu.png" width="40" height="40" class="me-2 rounded-circle"></a>CampusHub</h3>
        <hr>
        <div class="nav flex-column nav-pills">
            <a href="admin-dashboard.php" class="nav-link text-white active bg-warning">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="manage-students.php" class="nav-link text-white">
                <i class="bi bi-people-fill me-2"></i> Students
            </a>
            <a href="manage-events.php" class="nav-link text-white">
                <i class="bi bi-calendar-event me-2"></i> Events
            </a>
            <a href="manage-registrations.php" class="nav-link text-white">
                <i class="bi bi-clipboard-check me-2"></i> Registrations
            </a>
            <a href="manage-media.php" class="nav-link text-white">
                <i class="bi bi-images me-2"></i> Media
            </a>
            <a href="manage-announcements.php" class="nav-link text-white">
                <i class="bi bi-megaphone me-2"></i> Announcements
            </a>
             <a href="manage-messages.php" class="nav-link text-white">
                <i class="bi bi-chat-dots me-2"></i> Messages
            </a>
            <div class="mt-auto pt-3">
                <hr>
                <a href="#" onclick="logout();" class="nav-link text-white fw-bold">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/notiflix-aio-3.2.8.min.js"></script>
<script src="assets/js/admin-logout.js"></script>