<?php
session_start();
header('Content-Type: application/json');
include 'connect.php';

// Check database connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

try {
    // Verify table exists
    $result = $conn->query("SHOW TABLES LIKE 'students_registration_login'");
    if ($result->num_rows == 0) {
        error_log("Table students_registration_login does not exist");
        echo json_encode(['error' => 'Table students_registration_login does not exist']);
        exit;
    }

    // Get form data from POST (matching frontend form)
    $firstName = isset($_POST['firstName']) ? trim($_POST['firstName']) : '';
    $lastName = isset($_POST['lastName']) ? trim($_POST['lastName']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $confirmPassword = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // Log received data for debugging
    error_log("Received data: " . print_r($_POST, true));

    // Validate input
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || empty($gender) || empty($dob) || empty($password) || empty($confirmPassword)) {
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'Invalid email format']);
        exit;
    }

    // Validate phone number format (basic check for digits, dashes, or plus sign)
    if (!preg_match('/^[0-9+\-\s]+$/', $phone)) {
        echo json_encode(['error' => 'Invalid phone number format']);
        exit;
    }

    // Validate gender
    $valid_genders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $valid_genders)) {
        echo json_encode(['error' => 'Invalid gender']);
        exit;
    }

    // Validate date of birth format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || !strtotime($dob)) {
        echo json_encode(['error' => 'Invalid date of birth format']);
        exit;
    }

    // Validate passwords
    if ($password !== $confirmPassword) {
        echo json_encode(['error' => 'Passwords do not match']);
        exit;
    }

    if (strlen($password) < 8) {
        echo json_encode(['error' => 'Password must be at least 8 characters long']);
        exit;
    }

    // Check if email is already used
    $stmt = $conn->prepare("SELECT Email FROM students_registration_login WHERE Email = ?");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['error' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['error' => 'Email is already in use']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Insert student record
    $stmt = $conn->prepare("INSERT INTO students_registration_login (First_Name, Last_Name, Email, Phone_No, Gender, DOB, Password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['error' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("sssssss", $firstName, $lastName, $email, $phone, $gender, $dob, $password);

    if ($stmt->execute()) {
        $student_id = $stmt->insert_id;
        $_SESSION["Student_ID"] = $student_id;
        $_SESSION["student_email"] = $email;
        $_SESSION["student_name"] = "$firstName $lastName";
        echo json_encode(['success' => 'Student added successfully']);
    } else {
        error_log("Insert failed: " . $stmt->error);
        echo json_encode(['error' => 'Failed to add student: ' . $stmt->error]);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception: " . $e->getMessage());
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>