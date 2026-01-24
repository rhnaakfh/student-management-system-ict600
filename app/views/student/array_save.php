<?php
session_start();
require_once "db.php";

if ($_SESSION['accessrole'] !== 'admin') {
    header("Location: student_list.php");
    exit;
}

foreach ($_POST['marks'] as $studentId => $mark) {
    $stmt = mysqli_prepare($conn,
        "UPDATE STUDENT SET MARKS = ? WHERE STUDENTID = ?"
    );
    mysqli_stmt_bind_param($stmt, "ds", $mark, $studentId);
    mysqli_stmt_execute($stmt);
}

header("Location: student_list.php");
exit;
