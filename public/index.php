<?php
// public/index.php (FRONT CONTROLLER)

require_once "../app/controllers/AuthController.php";
require_once "../app/controllers/DashboardController.php";
require_once "../app/controllers/StudentController.php";

$page = $_GET['page'] ?? 'home';

switch ($page) {

    /* =========================
       AUTH MODULE
    ========================== */
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth = new AuthController();
            $error = $auth->login($_POST['username'], $_POST['password']);

            if ($error) {
                session_start();
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => $error
                ];
                header("Location: /student_management/public/index.php?page=login");
                exit;
            }
        } else {
            require "../app/views/auth/login.php";
        }
        break;


    case 'logout':
        (new AuthController())->logout();
        break;

    /* =========================
       DASHBOARD (ROLE BASED)
    ========================== */
    case 'dashboard':
        (new DashboardController())->index();
        break;

    case 'student_dashboard':
        (new DashboardController())->student();
        break;

    /* =========================
       STUDENT MODULE
    ========================== */
    case 'students':
        (new StudentController())->index();
        break;

    case 'student_view':
        (new StudentController())->show($_GET['id'] ?? '');
        break;

    case 'student_edit':
        (new StudentController())->edit($_GET['id'] ?? '');
        break;

    case 'student_update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new StudentController())->update($_POST['studentid'], $_POST);
        }
        break;

    case 'student_delete':
        (new StudentController())->destroy($_GET['id'] ?? '');
        break;

    case 'student_add':
        (new StudentController())->add();
        break;

    case 'student_store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            (new StudentController())->store($_POST);
        }
        break;

    /* =========================
       STATIC PAGES
    ========================== */
    case 'about':
        require "../app/views/about.php";
        break;

    default:
        require "../app/views/home.php";
}
