<?php
// Ensure session is active before reading user data
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Redirect to login if user is not authenticated
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Get the current filename to highlight the active link
$active_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <span class="nav-logo-icon me-2"></span>
            <span class="neon-text-pink">FIT</span>TRACK
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page == 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page == 'diet.php') ? 'active' : '' ?>" href="diet.php">
                        Diet
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page == 'workouts.php') ? 'active' : '' ?>" href="workouts.php">
                        Workouts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page == 'bmi.php') ? 'active' : '' ?>" href="bmi.php">
                        BMI Calc
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($active_page == 'profile.php') ? 'active' : '' ?>" href="profile.php">
                        Profile
                    </a>
                </li>
                
                <li class="nav-item ms-lg-3 mt-3 mt-lg-0 d-flex align-items-center">
                    <span class="text-white-50 me-3 small">
                        Hi, <b class="text-white"><?= htmlspecialchars($_SESSION['user']) ?></b>
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
