<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="/student_management/assets/css/style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="home-wrapper">

    <!-- Decorative glow -->
    <div class="home-glow"></div>

    <!-- Main card -->
    <div class="home-card home-animate">

        <span class="home-badge">Individual Assignment</span>

        <h1 class="home-title">
            Student Information<br>
            <span>System</span>
        </h1>

        <p class="home-subtitle">
            A web-based system assignment developed for the<br>
            <strong>ICT600 – Web Technology & Application</strong> course.
        </p>

        <div class="home-divider"></div>

        <p class="home-description">
            This system enables role-based access control where
            <strong>administrators</strong> manage student records,
            while <strong>students</strong> can safely view their information.
        </p>

        <div class="home-actions">
            <a href="/student_management/app/views/auth/login.php"
               class="btn btn-primary btn-lg">
                Login to System
            </a>

            <a href="/student_management/public/index.php?page=about"
               class="btn btn-outline btn-lg">
                About Me
            </a>
        </div>

    </div>
</div>

</body>
</html>
