<?php
session_start();
require_once "db.php";

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

/* =========================
   FETCH USER BY USERNAME
========================= */
$stmt = mysqli_prepare($conn,
    "SELECT USERID, USERNAME, PASSWORD, ACCESSROLE, STATUS
     FROM USER
     WHERE USERNAME = ?"
);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);

/* =========================
   VALIDATION LOGIC
========================= */
if (!$user) {
    // Username not found
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Invalid username or password'
    ];
    header("Location: login.php");
    exit;
}

if ($user['STATUS'] !== 'ACTIVE') {
    // Account inactive
    $_SESSION['flash'] = [
        'type' => 'warning',
        'message' => 'Your account is inactive. Please contact admin.'
    ];
    header("Location: login.php");
    exit;
}

if ($password !== $user['PASSWORD']) {
    // Wrong password
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Invalid username or password'
    ];
    header("Location: login.php");
    exit;
}

/* =========================
   LOGIN SUCCESS
========================= */
$_SESSION['userid']     = $user['USERID'];
$_SESSION['username']   = $user['USERNAME'];
$_SESSION['accessrole'] = $user['ACCESSROLE'];

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Login successful. Welcome!'
];

if ($user['ACCESSROLE'] === 'admin') {
    header("Location: ../dashboard.php");
} else {
    header("Location: ../student_dashboard.php");
}
exit;
