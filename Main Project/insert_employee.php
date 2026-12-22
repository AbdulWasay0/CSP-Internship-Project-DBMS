<?php
session_start();
include 'connect.php';

header('Content-Type: application/json');

// Function to validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Validate all required fields
    $required = ['name', 'email', 'position', 'department', 'password', 'confirm_password'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Missing required field: $field"]);
            exit;
        }
    }

    // Get and trim input values
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $position = trim($_POST['position']);
    $department = trim($_POST['department']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate email format
    if (!isValidEmail($email)) {
        http_response_code(400);
        echo json_encode(['error' => "Invalid email format"]);
        exit;
    }

    // Validate password match
    if ($password !== $confirm_password) {
        http_response_code(400);
        echo json_encode(['error' => "Passwords do not match"]);
        exit;
    }

    // Validate password length (minimum 8 characters)
    if (strlen($password) < 8) {
        http_response_code(400);
        echo json_encode(['error' => "Password must be at least 8 characters"]);
        exit;
    }

    // Sanitize inputs (except password - storing as plain text)
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $position = $conn->real_escape_string($position);
    $department = $conn->real_escape_string($department);
    $password = $conn->real_escape_string($password); // Storing plain text - NOT RECOMMENDED

    // Check if email already exists
    $check_sql = "SELECT id FROM faculty_profile WHERE email = '$email'";
    $result = $conn->query($check_sql);
    if ($result->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['error' => "Email already exists"]);
        exit;
    }

    // Insert new employee with plain text password
    $sql = "INSERT INTO faculty_profile (name, email, position, department, password) 
            VALUES ('$name', '$email', '$position', '$department', '$password')";

    if ($conn->query($sql) === TRUE) {
        http_response_code(201);
        echo json_encode([
            'success' => 'Employee added successfully',
            'employee_id' => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => "Database error: " . $conn->error]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>