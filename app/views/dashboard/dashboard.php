<?php
// app/views/dashboard/dashboard.php

$username = htmlspecialchars($_SESSION['username'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="layout">

<aside class="sidebar">
    <h3 class="sidebar-title">Admin Panel</h3>

    <a href="/student_management/public/index.php" class="menu-item active">
        Dashboard
    </a>

    <a href="/student_management/public/index.php?page=students"
       class="menu-item">
        Student List
    </a>

    <a href="/student_management/public/index.php?page=logout"
        class="menu-item logout">
        Logout
    </a>
</aside>

<main class="content">

<h2>Welcome, <?= $username ?></h2>

<div class="dashboard-grid">

    <div class="dash-card">
        <h3>Student Records</h3>
        <p>Manage student information, marks and profiles.</p>
        <a href="/student_management/public/index.php?page=students"
           class="btn btn-primary">
            Open Module
        </a>
    </div>

    <div class="dash-card dash-role">
        <h3>System Role</h3>
        <span class="badge-admin">ADMIN</span>
    <p class="role-note">Administrator access enabled.</p>

    </div>

</div>

</main>
</div>

</body>
</html>
