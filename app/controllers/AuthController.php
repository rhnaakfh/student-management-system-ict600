<?php
/**
 * AuthController
 * ---------------------------
 * Handles user authentication logic:
 * - Login validation
 * - Session creation
 * - Role-based redirection
 * - Logout process
 */

// Include required model files using absolute paths
// __DIR__ ensures correct path regardless of where the file is called from
require_once __DIR__ . "/../models/Database.php";
require_once __DIR__ . "/../models/User.php";

class AuthController {

    // Database connection object
    private $conn;

    // User model object for user-related database operations
    private $userModel;

    /**
     * Constructor
     * ---------------------------
     * Initializes database connection and User model
     */
    public function __construct() {
        // Create database instance
        $database = new Database();

        // Establish database connection
        $this->conn = $database->connect();

        // Pass database connection to User model
        $this->userModel = new User($this->conn);
    }

    /* =========================
       LOGIN PROCESS
       =========================
       - Validates username and password
       - Checks user status
       - Creates session
       - Redirects user based on role
    */
    public function login($username, $password) {

        // Retrieve user data by username
        $user = $this->userModel->getUserByUsername($username);

        // If username does not exist
        if (!$user) {
            return "Invalid username or password.";
        }

        // Check if account is active
        if ($user['STATUS'] !== 'ACTIVE') {
            return "Your account is inactive. Please contact admin.";
        }

        // Validate password
        if ($password !== $user['PASSWORD']) {
            return "Invalid username or password.";
        }

        // Start session for authenticated user
        session_start();

        // Store user information in session
        $_SESSION['userid']     = $user['USERID'];
        $_SESSION['username']   = $user['USERNAME'];
        $_SESSION['accessrole'] = $user['ACCESSROLE'];

        /* =========================
           ROLE-BASED REDIRECTION
           =========================
           -Admin will lead to Admin Dashboard
           -Student will lead to Student Dashboard
        */
        if ($user['ACCESSROLE'] === 'admin') {
            header("Location: /student_management/public/index.php?page=dashboard");
        } else {
            header("Location: /student_management/public/index.php?page=student_dashboard");
        }

        // Stop further execution after redirect
        exit;
    }

    /* =========================
       LOGOUT PROCESS
       =========================
       - Destroys user session
       - Redirects to login page
    */
    public function logout() {

        // Start session to access session variables
        session_start();

        // Remove all session data
        session_destroy();

        // Redirect user to login page
        header("Location: /student_management/public/index.php?page=login");
        exit;
    }
}
