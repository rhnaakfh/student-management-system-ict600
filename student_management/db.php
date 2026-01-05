<?php
$conn = mysqli_connect("localhost", "root", "", "DBASSIGNMENT");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
