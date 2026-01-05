<?php
session_start();

/* =========================
   AUTH GUARD
========================= */
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['accessrole']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: student_dashboard.php");
    exit;
}

/* =========================
   SAFE OUTPUT
========================= */
$username = isset($_SESSION['username'])
    ? htmlspecialchars($_SESSION['username'])
    : 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3 class="sidebar-title">Admin Panel</h3>

        <a href="dashboard.php" class="menu-item active">Dashboard</a>
        <a href="/student_management/student_list.php" class="menu-item">Student List</a>
        <a href="/student_management/logout.php" class="menu-item logout">
            Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="content">

        <h2>Welcome, <?= $username ?></h2>

        <div class="dashboard-grid">

            <div class="dash-card">
                <h3>Student Records</h3>
                <p>Manage student information, marks and profiles.</p>
                <a href="/student_management/student_list.php" class="btn btn-primary">
                    Open Module
                </a>
            </div>

            <div class="dash-card">
                <h3>System Role</h3>
                <p>Administrator access enabled.</p>
                <span class="badge-admin">ADMIN</span>
            </div>

        </div>

    </main>

</div>

</body>
</html>
