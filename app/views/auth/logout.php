<?php
// Load the authentication controller
require_once "../../controllers/AuthController.php";

// Create an instance of AuthController
$auth = new AuthController();

// Execute logout logic
// This should destroy the session and redirect the user
$auth->logout();
