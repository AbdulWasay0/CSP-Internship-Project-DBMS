<?php
// Database connection
include("connect.php");
// Query to fetch CSP applicants
$query = "SELECT Student_ID AS id, name, Semester AS program, Department, Status 
          FROM csp_applicants 
          WHERE Status IN ('Accepted', 'Pending', 'Rejected')";

try {
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return the results as JSON
    header('Access-Control-Allow-Origin: *'); // Allow CORS for testing
    header('Content-Type: application/json');
    echo json_encode($applicants);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Query failed: ' . $e->getMessage()]);
    exit();
}
?>