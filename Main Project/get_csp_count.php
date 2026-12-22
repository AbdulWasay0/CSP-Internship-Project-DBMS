<?php
header('Content-Type: application/json');

include('connect.php');

// Query to get the count of CSP activities
$sql = "SELECT COUNT(*) as csps FROM csp_activities";
$result = $conn->query($sql);

if ($result) {
    $row = $result->fetch_assoc();
    echo json_encode(['csps' => $row['csps']]);
} else {
    echo json_encode(['error' => 'Query failed: ' . $conn->error]);
}

$conn->close();
?>