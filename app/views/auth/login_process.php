<?php
// Load the authentication controller
require_once "../../controllers/AuthController.php";

// Only process the request if the form was submitted using POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve and clean user input
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Create an instance of AuthController
    $auth = new AuthController();

    // Attempt login and capture any error message
    // login() should return NULL on success or an error string on failure
    $error = $auth->login($username, $password);

    // If login fails, store error message in session and redirect back
    if ($error) {
        session_start();

        // Flash message pattern for one-time error display
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => $error
        ];

        // Redirect back to login page
        header("Location: login.php");
        exit;
    }
}
