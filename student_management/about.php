<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About My Assignment</title>

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page-center">
    <div class="container public-card">

        <h2>About This System</h2>

        <!-- INTRO -->
        <section>
            <p>
                This Student Information System is developed as part of the
                <strong>ICT600 Web Technology and Application</strong> course.
            </p>
        </section>

        <!-- HIGHLIGHT -->
        <div class="public-highlight">
            This system implements <strong>role-based access control</strong>
            to ensure secure handling of student information.
        </div>

        <!-- DESCRIPTION -->
        <section>
            <p>
                Administrators are allowed to add, update, delete and view
                student records. Meanwhile, students can only view student
                information in a read-only mode to maintain data integrity
                and system security.
            </p>
        </section>

        <!-- FOOTER INFO -->
        <div class="public-footer">
            <strong>Developed by:</strong> Raihana Afikah Binti Nik Mohd Yusoff<br>
            <strong>Student ID:</strong> 001208040306<br>
            <strong>Technologies Used:</strong> PHP, MySQL, HTML, CSS, JavaScript
        </div>

        <!-- ACTION -->
        <div style="text-align:center; margin-top:30px;">
            <a href="login.php" class="btn btn-primary">
                Ready To Login
            </a>
        </div>

    </div>
</div>

</body>
</html>
