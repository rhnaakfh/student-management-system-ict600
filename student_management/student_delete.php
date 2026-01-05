<?php
session_start();
require_once "db.php";

/* =========================
   AUTH GUARD (ADMIN ONLY)
========================= */
if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Unauthorized access'
    ];
    header("Location: student_list.php");
    exit;
}

$id = $_GET['id'] ?? '';

if ($id === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Invalid student record'
    ];
    header("Location: student_list.php");
    exit;
}

/* =========================
   DELETE STUDENT
========================= */
$stmt = mysqli_prepare($conn, "DELETE FROM STUDENT WHERE STUDENTID = ?");
mysqli_stmt_bind_param($stmt, "s", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Student record deleted successfully'
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Failed to delete student record'
    ];
}

header("Location: student_list.php");
exit;
