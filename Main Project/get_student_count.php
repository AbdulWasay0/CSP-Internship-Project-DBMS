<?php
include 'connect.php';

$query = "SELECT COUNT(*) AS total_students FROM students_registration_login";
$result = $conn->query($query);

if ($result) {
    $row = $result->fetch_assoc();
    echo json_encode(['students' => $row['total_students']]);
} else {
    echo json_encode(['students' => 0]);
}

$conn->close();
?>
