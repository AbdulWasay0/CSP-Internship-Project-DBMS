<?php
header('Content-Type: application/json');
include 'connect.php';

try {
    // Get JSON input
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? (int)$data['id'] : 0;

    // Validate input
    if ($id <= 0) {
        echo json_encode(['error' => 'Invalid employee ID']);
        exit;
    }

    // Check if employee exists
    $stmt = $conn->prepare("SELECT id FROM faculty_profile WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        echo json_encode(['error' => 'Employee not found']);
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Delete employee
    $stmt = $conn->prepare("DELETE FROM faculty_profile WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => 'Employee deleted successfully']);
    } else {
        echo json_encode(['error' => 'Failed to delete employee']);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>