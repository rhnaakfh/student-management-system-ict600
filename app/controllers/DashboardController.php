<?php
/**
 * DashboardController
 * ---------------------------
 * Controls access to dashboard pages based on user role.
 * - Admin users see the admin dashboard
 * - Student users see the student dashboard
 */

class DashboardController {

    /**
     * Main dashboard entry point
     * --------------------------------
     * Redirects user to the correct dashboard
     * based on their access role.
     */
    public function index() {

        // Start session to access login information
        session_start();

        // If user is not logged in, redirect to login page
        if (!isset($_SESSION['userid'])) {
            header("Location: ../views/auth/login.php");
            exit;
        }

        // Retrieve user role from session
        // Default role is 'student' if not set
        $role = $_SESSION['accessrole'] ?? 'student';

        // Load dashboard view based on user role
        if ($role === 'admin') {
            // Admin dashboard view
            require __DIR__ . "/../views/dashboard/dashboard.php";
        } else {
            // Student dashboard view
            require __DIR__ . "/../views/dashboard/student_dashboard.php";
        }
    }

    /**
     * Student dashboard access
     * Allows only students to access student dashboard directly.
     */
    public function student() {

        // Start session
        session_start();

        // Restrict access to student users only
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'student') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Load student dashboard view
        require __DIR__ . "/../views/dashboard/student_dashboard.php";
    }

}
