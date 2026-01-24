<?php
// app/models/User.php

/**
 * User Model
 * -------------------------------------------------
 * Handles database operations related to users.
 * Used mainly for authentication (login).
 */

class User {

    // Database connection
    private $conn;

    // User table name
    private $table = "USER";

    /**
     * Constructor
     * -------------------------------------------------
     * Receives database connection.
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * getUserByUsername()
     * -------------------------------------------------
     * Retrieves user record based on username.
     * Used during login authentication.
     */
    public function getUserByUsername($username) {

        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->table} WHERE USERNAME = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
