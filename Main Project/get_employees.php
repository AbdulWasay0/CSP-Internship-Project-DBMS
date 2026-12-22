<?php
header('Content-Type: application/json');
include 'connect.php';

try {
    $query = "SELECT id, name, email, position, department FROM faculty_profile";
    $result = $conn->query($query);

    $employees = [];
    while ($row = $result->fetch_assoc()) {
        $employees[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email'],
            'position' => $row['position'],
            'department' => $row['department']
        ];
    }

    echo json_encode($employees);
} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to fetch employees: ' . $e->getMessage()]);
}

$conn->close();
?>