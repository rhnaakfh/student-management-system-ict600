<?php
// ==================================================
// Student Dashboard View
// ==================================================

// Start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Access control: only students allowed
if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'student') {
    header("Location: /student_management/public/index.php?page=login");
    exit;
}

// Safe session values
$username  = htmlspecialchars($_SESSION['username']);
$studentId = (int) $_SESSION['userid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <!-- Global styles -->
    <link rel="stylesheet" href="/student_management/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="layout">

    <!-- ==========================================
         SIDEBAR
    =========================================== -->
    <aside class="sidebar">

        <!-- Logo
        <div class="sidebar-logo">
            <img src="/student_management/assets/img/uitm_logo3.png" alt="UiTM Logo">
        </div> -->

        <div class="sidebar-title">
            Student Panel
        </div>

        <a href="/student_management/public/index.php?page=student_dashboard"
        class="menu-item active">
            Dashboard
        </a>

        <a href="/student_management/public/index.php?page=students"
        class="menu-item">
            Student Records
        </a>

        <a href="/student_management/public/index.php?page=student_view&id=<?= $studentId ?>"
        class="menu-item">
            My Profile
        </a>

        <a href="/student_management/public/index.php?page=logout"
        class="menu-item logout">
            Logout
        </a>

    </aside>


    <!-- ==========================================
         MAIN CONTENT
    =========================================== -->
    <main class="content">

        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <span class="home-badge">STUDENT PANEL</span>

            <h2>
                Welcome back,
                <span class="username"><?= $username ?></span>
            </h2>

            <p class="dashboard-subtitle">
                Read-only access · Editing is disabled
            </p>
        </div>


        <!-- Dashboard Cards -->
        <div class="dashboard-grid">

            <!-- My Profile (Primary Card) -->
            <div class="dash-card primary">
                <h3>My Profile</h3>
                <p>
                    View your personal student details and academic information.
                </p>

                <a href="/student_management/public/index.php?page=student_view&id=<?= $studentId ?>"
                   class="btn btn-primary btn-full">
                    View Profile
                </a>
            </div>

            <!-- Student Records -->
            <div class="dash-card">
                <h3>Student Records</h3>
                <p>
                    Browse all students in the system (read-only mode).
                </p>

                <a href="/student_management/public/index.php?page=students"
                   class="btn btn-primary btn-full">
                    View Records
                </a>
            </div>

            <!-- Access Level -->
            <div class="dash-card dash-role">
                <h3>Access Level</h3>

                <span class="badge-admin">STUDENT</span>

                <p class="role-note">
                    You are not allowed to create, edit, or delete records.
                </p>
            </div>

        </div>

    </main>
</div>

</body>
</html>
