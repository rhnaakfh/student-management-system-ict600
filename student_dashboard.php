<?php
session_start();

/* =========================
   AUTH GUARD (STUDENT ONLY)
========================= */

// Not logged in
if (!isset($_SESSION['userid'])) {
    header("Location: /student_management/login.php");
    exit;
}

// Admin should not access student dashboard
if ($_SESSION['accessrole'] === 'admin') {
    header("Location: /student_management/dashboard.php");
    exit;
}

// Safe output
$username  = htmlspecialchars($_SESSION['username'] ?? 'Student');
$studentId = $_SESSION['userid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Dashboard</title>

<link rel="stylesheet" href="/student_management/assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

<div class="layout">

    <!-- =========================
         SIDEBAR (STUDENT)
    ========================= -->
    <aside class="sidebar">
        <h3 class="sidebar-title">Student Panel</h3>

        <a href="student_dashboard.php" class="menu-item active">
            Dashboard
        </a>

        <a href="/student_management/student_list.php" class="menu-item">
            Student Records
        </a>

        <a href="/student_management/student_view.php?id=<?= $studentId ?>" class="menu-item">
            My Profile
        </a>

        <a href="/student_management/logout.php" class="menu-item logout">
            Logout
        </a>
    </aside>

    <!-- =========================
         MAIN CONTENT
    ========================= -->
    <main class="content">

        <h2>Welcome, <?= $username ?></h2>
        <p style="color:#cfd2ef; margin-bottom:30px;">
            You are logged in as a student. You may view student records but cannot modify them.
        </p>

        <div class="dashboard-grid">

            <!-- View Own Record -->
            <div class="dash-card">
                <h3>My Student Profile</h3>
                <p>
                    View your personal student information such as name,
                    contact details, and marks.
                </p>
                <a href="/student_management/student_view.php?id=<?= $studentId ?>"
                   class="btn btn-primary">
                    View My Profile
                </a>
            </div>

            <!-- View All Students -->
            <div class="dash-card">
                <h3>Student List</h3>
                <p>
                    View the list of all students in the system.
                    Editing and deletion are restricted for students.
                </p>
                <a href="/student_management/student_list.php"
                   class="btn btn-secondary">
                    View Student Records
                </a>
            </div>

            <!-- Role Info -->
            <div class="dash-card">
                <h3>Access Role</h3>
                <p>
                    Your access role determines the actions you can perform
                    within the system.
                </p>
                <span class="badge-admin">STUDENT</span>
            </div>

        </div>

    </main>

</div>

</body>
</html>
