<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "csp_and_internship"; // ✅ No space before or after
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Failed to connect DB: " . $conn->connect_error);
}
?>