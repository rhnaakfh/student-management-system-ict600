<?php
/**
 * Database
 * -------------------------------------------------
 * Handles database connection for the system.
 * Uses MySQLi to connect to the MySQL database.
 *
 * This class centralizes database configuration
 * so it can be reused by all models.
 */
class Database {

    /**
     * connect()
     * -------------------------------------------------
     * Establishes and returns a MySQL database connection.
     *
     * @return mysqli
     */
    public static function connect() {

        // Database connection parameters
        $host = "localhost";
        $user = "root";
        $pass = "";
        $dbname = "DBASSIGNMENT";

        // Create and return connection
        return mysqli_connect($host, $user, $pass, $dbname);
    }
}
