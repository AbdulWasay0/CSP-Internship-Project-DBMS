<?php
session_start();
header('Content-Type: application/json');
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

    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $id = isset($data['id']) ? trim($data['id']) : '';
    $firstName = isset($data['firstName']) ? trim($data['firstName']) : '';
    $lastName = isset($data['lastName']) ? trim($data['lastName']) : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $phone = isset($data['phone']) ? trim($data['phone']) : '';
    $gender = isset($data['gender']) ? trim($data['gender']) : '';
    $dob = isset($data['dob']) ? trim($data['dob']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    error_log("Received data: " . print_r($data, true));

    if (empty($id) || empty($firstName) || empty($lastName) || empty($email) || empty($phone) || empty($gender) || empty($dob)) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields except password are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format']);
        exit;
    }

    if (!preg_match('/^[0-9+\-\s]+$/', $phone)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid phone number format']);
        exit;
    }

    $valid_genders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $valid_genders)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid gender']);
        exit;
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob) || !strtotime($dob)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid date of birth format']);
        exit;
    }

    if (!empty($password) && strlen($password) < 8) {
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 8 characters long']);
        exit;
    }

    $stmt = $conn->prepare("SELECT Student_ID FROM students_registration_login WHERE Email = ? AND Student_ID != ?");
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        http_response_code(500);
        echo json_encode(['error' => 'Database error: ' . $conn->error]);
        exit;
    }

    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['error' => 'Email is already in use']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    if (!empty($password)) {
        $stmt = $conn->prepare("UPDATE students_registration_login SET First_Name = ?, Last_Name = ?, Email = ?, Phone_No = ?, Gender = ?, DOB = ?, Password = ? WHERE Student_ID = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("sssssssi", $firstName, $lastName, $email, $phone, $gender, $dob, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE students_registration_login SET First_Name = ?, Last_Name = ?, Email = ?, Phone_No = ?, Gender = ?, DOB = ? WHERE Student_ID = ?");
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            http_response_code(500);
            echo json_encode(['error' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("ssssssi", $firstName, $lastName, $email, $phone, $gender, $dob, $id);
    }
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            if (isset($_SESSION['Student_ID']) && $_SESSION['Student_ID'] == $id) {
                $_SESSION['student_email'] = $email;
                $_SESSION['student_name'] = "$firstName $lastName";
            }
            echo json_encode(['success' => 'Student updated successfully']);
        } else {
            echo json_encode(['error' => 'No changes made or student not found']);
        }
    } else {
        error_log("Update failed: " . $stmt->error);
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update student: ' . $stmt->error]);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>