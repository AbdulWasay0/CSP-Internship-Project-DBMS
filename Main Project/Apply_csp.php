<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'csp_and_internship';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['Name'], $_POST['Semester'], $_POST['Department'])) {
        echo json_encode(["success" => false, "message" => "Missing input fields."]);
        exit();
    }
    $name = $_POST['Name'];
    $semester = $_POST['Semester'];
    $department = $_POST['Department'];
    $status = 'Pending';

    $stmt = $conn->prepare("INSERT INTO csp_applicantions (Name, Semester, Department, Status) VALUES (?, ?, ?, ?)");

    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "SQL prepare failed: " . $conn->error]);
        exit();
    }

    $stmt->bind_param("ssss", $name, $semester, $department, $status);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Application submitted."]);
    } else {
        echo json_encode(["success" => false, "message" => "Execution failed: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}

$conn->close();
?>
