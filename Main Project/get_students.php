<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Adjust for production

include 'connect.php';

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

try {
    $result = $conn->query("SHOW TABLES LIKE 'students_registration_login'");
    if ($result->num_rows == 0) {
        error_log("Table students_registration_login does not exist");
        http_response_code(500);
        echo json_encode(['error' => 'Table students_registration_login does not exist']);
        exit;
    }

    $stmt = $conn->prepare("SELECT Student_ID AS id, First_Name AS firstName, Last_Name AS lastName, Email AS email, Phone_No AS phone, Gender AS gender, DOB AS dob FROM students_registration_login");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>