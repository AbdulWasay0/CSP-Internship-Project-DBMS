<?php
// get_internship_count.php

$host = "localhost";
$username = "root";
$password = "";
$database = "csp_and_internship";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

$sql = "SELECT COUNT(*) AS total FROM internships";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo json_encode(["internships" => (int)$row['total']]);
} else {
    echo json_encode(["internships" => 0]);
}

$conn->close();
?>
