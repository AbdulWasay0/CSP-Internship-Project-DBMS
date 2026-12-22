<?php
session_start();  // start session here

header('Content-Type: application/json; charset=utf-8');

// Check if student is logged in and get their student_ID
if (!isset($_SESSION['student_ID'])) {
    // You can decide to send a warning, or just proceed as anonymous user
    // For example, send an empty list or message
    // echo json_encode(['error' => 'Not logged in']);
    // exit;

    // OR simply continue to show internships anyway (recommended)
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "csp_and_internship";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => "Database connection failed: " . $conn->connect_error]);
    exit;
}

try {
    $sql = "SELECT id, title, company, DOS, description FROM internships ORDER BY DOS DESC";
    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $internships = [];
    while ($row = $result->fetch_assoc()) {
        $internships[] = [
            'id' => (int)$row['id'],
            'title' => htmlspecialchars_decode($row['title']),
            'company' => htmlspecialchars_decode($row['company']),
            'DOS' => $row['DOS'],
            'description' => htmlspecialchars_decode($row['description'])
        ];
    }

    echo json_encode($internships, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
} finally {
    $conn->close();
}
?>
