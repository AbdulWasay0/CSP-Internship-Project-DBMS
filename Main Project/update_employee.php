<?php
header('Content-Type: application/json');
include 'connect.php';

try {
    // Get JSON input
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    $name = isset($data['name']) ? trim($data['name']) : '';
    $email = isset($data['email']) ? trim($data['email']) : '';
    $position = isset($data['position']) ? trim($data['position']) : '';
    $department = isset($data['department']) ? trim($data['department']) : '';
    $password = isset($data['password']) ? trim($data['password']) : '';

    // Validate input
    if ($id <= 0 || empty($name) || empty($email) || empty($position) || empty($department)) {
        echo json_encode(['error' => 'All fields except password are required']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'Invalid email format']);
        exit;
    }

    // Check if email is already used by another employee
    $stmt = $conn->prepare("SELECT id FROM faculty_profile WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['error' => 'Email is already in use']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Validate department
    $valid_departments = ['IT', 'HR', 'Finance', 'Operations'];
    if (!in_array($department, $valid_departments)) {
        echo json_encode(['error' => 'Invalid department']);
        exit;
    }

    // Validate password if provided
    if (!empty($password) && strlen($password) < 8) {
        echo json_encode(['error' => 'Password must be at least 8 characters long']);
        exit;
    }

    // Update employee record
    if (!empty($password)) {
        // Include password in the update if provided
        $stmt = $conn->prepare("UPDATE faculty_profile SET name = ?, email = ?, position = ?, department = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $name, $email, $position, $department, $password, $id);
    } else {
        // Exclude password if not provided
        $stmt = $conn->prepare("UPDATE faculty_profile SET name = ?, email = ?, position = ?, department = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $email, $position, $department, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Employee updated successfully']);
    } else {
        echo json_encode(['error' => 'Failed to update employee']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>