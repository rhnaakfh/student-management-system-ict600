<?php

session_start();

if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../controllers/StudentController.php";

$id = $_GET['id'] ?? '';

if ($id === '') {
    header("Location: student_list.php");
    exit;
}

$controller = new StudentController();
$controller->destroy($id);
