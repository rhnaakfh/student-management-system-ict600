<?php
/**
 * StudentController
 * -------------------------------------------------
 * Handles all student system operations:
 * - View student list
 * - View student details
 * - Add student
 * - Edit student
 * - Delete student
 *
 * Implements role-based access control:
 * - Admin: Whole CRUD access
 * - Student: Read-only access
 */

// Include database connection and Student model
require_once __DIR__ . "/../models/Database.php";
require_once __DIR__ . "/../models/Student.php";

class StudentController {

    // Database connection object
    private $conn;

    // Student model instance
    private $studentModel;

    /**
     * Constructor
     * -------------------------------------------------
     * Establishes database connection
     * and initializes Student model.
     */
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();

        // Inject database connection into model
        $this->studentModel = new Student($this->conn);
    }

    /* ==================================================
       DISPLAY STUDENT LIST (ADMIN + STUDENT ACCESS)
    =================================================== */
    public function index() {

        // Start session to check login status
        session_start();

        // Authentication guard
        // Redirect user if not logged in
        if (!isset($_SESSION['userid'])) {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        /* --------------------------
           PAGINATION SETUP
        -------------------------- */
        $limit = 10; // Records per page

        // Get current page number from URL (?p=)
        $currentPage = isset($_GET['p']) && is_numeric($_GET['p'])
            ? (int)$_GET['p']
            : 1;

        // Calculate SQL offset
        $offset = ($currentPage - 1) * $limit;

        /* --------------------------
           SEARCH FILTER
        -------------------------- */
        $search = $_GET['search'] ?? '';

        /* --------------------------
           FETCH STUDENT DATA
        -------------------------- */
        $students   = $this->studentModel->getAllStudents($limit, $offset, $search);
        $totalRows = $this->studentModel->countStudents($search);
        $totalPages = ceil($totalRows / $limit);

        // Expose current page variable to view
        $currentPage = $currentPage;

        // Load student list view
        require __DIR__ . "/../views/student/student_list.php";
    }

    /* =========================
       VIEW STUDENT DETAILS (ADMIN OR STUDENT)
    ========================== */
    public function show($id) {

        session_start();

        // Authentication check
        if (!isset($_SESSION['userid'])) {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Authorization check:
        // Students can only view their own details record
        if ($_SESSION['accessrole'] === 'student' && $_SESSION['userid'] != $id) {
            die("Access denied.");
        }

        // Fetch student record by ID
        $student = $this->studentModel->getStudentById($id);

        if (!$student) {
            die("Student not found.");
        }

        // Load student profile view
        require __DIR__ . "/../views/student/student_view.php";
    }

    /* =========================
       SHOW ADD STUDENT FORM (ADMIN ONLY)
    ========================== */
    public function add() {

        session_start();

        // Restrict access to admin only
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Load add student form
        require __DIR__ . "/../views/student/student_add.php";
    }

    /* =========================
       STORE NEW STUDENT (ADMIN ONLY)
    ========================== */
    public function store($data) {

        session_start();

        // Admin-only access
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Insert student data into database
        $this->studentModel->addStudent($data);

        // Success feedback message
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Student added successfully'
        ];

        // Redirect to student list
        header("Location: /student_management/public/index.php?page=students");
        exit;
    }

    /* =========================
       SHOW EDIT FORM (ADMIN ONLY)
    ========================== */
    public function edit($id) {

        session_start();

        // Admin-only access
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Retrieve student record
        $student = $this->studentModel->getStudentById($id);

        if (!$student) {
            die("Student not found.");
        }

        // Load edit form view
        require __DIR__ . "/../views/student/student_edit.php";
    }

    /* =========================
       UPDATE STUDENT RECORD (ADMIN ONLY)
    ========================== */
    public function update($id, $data) {

        session_start();

        // Admin-only access
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Update student information
        $this->studentModel->updateStudent($id, $data);

        // Success feedback
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Student record updated successfully'
        ];

        // Redirect back to list
        header("Location: /student_management/public/index.php?page=students");
        exit;
    }

    /* =========================
       DELETE STUDENT RECORD (ADMIN ONLY)
    ========================== */
    public function destroy($id) {

        session_start();

        // Admin-only access
        if (!isset($_SESSION['userid']) || $_SESSION['accessrole'] !== 'admin') {
            header("Location: /student_management/public/index.php?page=login");
            exit;
        }

        // Safety check
        if ($id === '') {
            header("Location: /student_management/public/index.php?page=students");
            exit;
        }

        // Delete student record
        $this->studentModel->deleteStudent($id);

        // Success feedback
        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Student record deleted successfully'
        ];

        // Redirect back to list
        header("Location: /student_management/public/index.php?page=students");
        exit;
    }
}
