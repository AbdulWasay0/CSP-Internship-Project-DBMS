<?php
include("connect.php");

header('Content-Type: application/json');

try {
    $sql = "SELECT 
                Student_ID,
                Name,
                Semester,
                Department,
                Status
            FROM 
                csp_applicantions"; // Make sure table name matches your database
    
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $applications = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $applications[] = $row;
        }
    }

    echo json_encode($applications);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>