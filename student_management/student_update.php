<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: student_list.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "UPDATE STUDENT SET
        FULLNAME = ?, ADDRESS1 = ?, ADDRESS2 = ?, POSTCODE = ?,
        CITY = ?, STATE = ?, GENDER = ?, RACE = ?, RELIGION = ?,
        CONTACTNO = ?, EMAIL = ?, MARKS = ?
     WHERE STUDENTID = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "sssssssssssds",
    $_POST['fullname'],
    $_POST['address1'],
    $_POST['address2'],
    $_POST['postcode'],
    $_POST['city'],
    $_POST['state'],
    $_POST['gender'],
    $_POST['race'],
    $_POST['religion'],
    $_POST['contactno'],
    $_POST['email'],
    $_POST['marks'],
    $_POST['studentid']
);

mysqli_stmt_execute($stmt);

header("Location: student_list.php");
exit;
