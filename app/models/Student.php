<?php
// app/models/Student.php

/**
 * Student Model
 * -------------------------------------------------
 * Handles all database operations related to
 * the STUDENT table.
 *
 * Implements CRUD operations:
 * - Create (Add student)
 * - Read (View student / list students)
 * - Update (Edit student)
 * - Delete (Remove student)
 */

class Student {

    // Database connection
    private $conn;

    // Database table name
    private $table = "STUDENT";

    /**
     * Constructor
     * -------------------------------------------------
     * Receives database connection from controller.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /* =========================
       GET ALL STUDENTS
       (Pagination + Search)
    ========================== */

    /**
     * getAllStudents()
     * -------------------------------------------------
     * Retrieves student records with pagination
     * and optional search filtering.
     */
    public function getAllStudents($limit, $offset, $search = '') {

        // Base SQL query
        $sql = "
            SELECT STUDENTID, FULLNAME, GENDER, RELIGION, MARKS
            FROM {$this->table}
        ";

        // Add search condition if keyword exists
        if ($search !== '') {
            $sql .= " WHERE STUDENTID LIKE ? OR FULLNAME LIKE ? ";
        }

        // Sorting and pagination
        $sql .= " ORDER BY FULLNAME ASC LIMIT ? OFFSET ?";

        $stmt = $this->conn->prepare($sql);

        // Bind parameters dynamically
        if ($search !== '') {
            $like = "%{$search}%";
            $stmt->bind_param("ssii", $like, $like, $limit, $offset);
        } else {
            $stmt->bind_param("ii", $limit, $offset);
        }

        // Execute and return result set
        $stmt->execute();
        return $stmt->get_result();
    }

    /* =========================
       COUNT STUDENTS (For Pagination)
    ========================== */

    /**
     * countStudents()
     * -------------------------------------------------
     * Returns total number of students,
     * with optional search filter.
     */
    public function countStudents($search = '') {

        $sql = "SELECT COUNT(*) AS total FROM {$this->table}";

        if ($search !== '') {
            $sql .= " WHERE STUDENTID LIKE ? OR FULLNAME LIKE ?";
        }

        $stmt = $this->conn->prepare($sql);

        if ($search !== '') {
            $like = "%{$search}%";
            $stmt->bind_param("ss", $like, $like);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'];
    }

    /* =========================
       GET SINGLE STUDENT
    ========================== */

    /**
     * getStudentById()
     * -------------------------------------------------
     * Retrieves a single student record
     * based on STUDENTID.
     */
    public function getStudentById($id) {

        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE STUDENTID = ?"
        );

        $stmt->bind_param("s", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    /* =========================
       ADD STUDENT
    ========================== */

    /**
     * addStudent()
     * -------------------------------------------------
     * Inserts a new student record into the database.
     */
    public function addStudent($data) {

        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table}
            (STUDENTID, FULLNAME, ADDRESS1, ADDRESS2, POSTCODE,
             CITY, STATE, GENDER, RACE, RELIGION, CONTACTNO, EMAIL)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssssssssssss",
            $data['STUDENTID'],
            $data['FULLNAME'],
            $data['ADDRESS1'],
            $data['ADDRESS2'],
            $data['POSTCODE'],
            $data['CITY'],
            $data['STATE'],
            $data['GENDER'],
            $data['RACE'],
            $data['RELIGION'],
            $data['CONTACTNO'],
            $data['EMAIL']
        );

        return $stmt->execute();
    }

    /* =========================
       UPDATE STUDENT
    ========================== */

    /**
     * updateStudent()
     * -------------------------------------------------
     * Updates an existing student record.
     */
    public function updateStudent($id, $data) {

        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET
                FULLNAME=?, ADDRESS1=?, ADDRESS2=?, POSTCODE=?,
                CITY=?, STATE=?, GENDER=?, RACE=?, RELIGION=?,
                CONTACTNO=?, EMAIL=?, MARKS=?
            WHERE STUDENTID=?
        ");

        $stmt->bind_param(
            "sssssssssssds",
            $data['fullname'],
            $data['address1'],
            $data['address2'],
            $data['postcode'],
            $data['city'],
            $data['state'],
            $data['gender'],
            $data['race'],
            $data['religion'],
            $data['contactno'],
            $data['email'],
            $data['marks'],
            $id
        );

        return $stmt->execute();
    }

    /* =========================
       DELETE STUDENT
    ========================== */

    /**
     * deleteStudent()
     * -------------------------------------------------
     * Deletes a student record from the database.
     */
    public function deleteStudent($id) {

        $stmt = $this->conn->prepare(
            "DELETE FROM {$this->table} WHERE STUDENTID = ?"
        );

        $stmt->bind_param("s", $id);
        return $stmt->execute();
    }
}
