<?php
include("connect.php");

header('Content-Type: application/json');

try {
    // Get JSON data from the request body
    $input = json_decode(file_get_contents('php://input'), true);

    $id = isset($input['id']) ? intval($input['id']) : 0;
    $status = isset($input['status']) ? trim($input['status']) : '';

    if ($id <= 0 || empty($status)) {
        throw new Exception("Invalid input data");
    }

    // Validate status
    $validStatuses = ['Pending', 'Accepted', 'Rejected'];
    if (!in_array($status, $validStatuses)) {
        throw new Exception("Invalid status value");
    }

    // Prepare the SQL update query
    $sql = "UPDATE csp_applicantions SET Status = ? WHERE Student_ID = ?"; // Corrected table name
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }

    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No changes made or applicant not found']);
    }

    $stmt->close();
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if ($conn) {
        $conn->close();
    }
}
?>