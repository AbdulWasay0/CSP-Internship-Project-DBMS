<?php
include("connect.php");
// Get form data
$student_name = $_POST['full_name'];
$semester = $_POST['semester'];
$cgpa = $_POST['cgpa'];
$department = $_POST['department'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO internship_applications (student_name, semester, cgpa, department) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssds", $student_name, $semester, $cgpa, $department);

// Execute the statement
if ($stmt->execute()) {
    // Return success response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Profile submitted successfully'
    ]);
} else {
    // Return error response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $stmt->error
    ]);
}

// Close connections
$stmt->close();
$conn->close();
?>