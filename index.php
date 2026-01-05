<?php
session_start();

if (isset($_SESSION['userid'])) {
    if ($_SESSION['accessrole'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: student_dashboard.php");
    }
    exit;
}

header("Location: student_management/about.php");
exit;
