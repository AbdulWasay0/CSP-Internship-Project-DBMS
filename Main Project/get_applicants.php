<?php
header('Content-Type: application/json');

include('connect.php');
$sql = "SELECT id, student_name, semester, cgpa, status FROM internship_applications";
$result = $conn->query($sql);

$applicants = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $applicants[] = $row;
    }
}

echo json_encode($applicants);
$conn->close();
?>