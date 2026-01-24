<?php

session_start();

if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../../controllers/StudentController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller = new StudentController();
    $controller->store($_POST);
}
