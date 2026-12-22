<?php
header('Content-Type: text/plain'); // simple plain text response

// Include your connection script
include 'connect.php';

// Get and sanitize POST data
$title = trim($_POST['title'] ?? '');
$activity_date = trim($_POST['activity_date'] ?? '');
$description = trim($_POST['description'] ?? '');

if (!$title || !$activity_date || !$description) {
    http_response_code(400);
    exit("All fields are required.");
}

// Use prepared statements for security
$stmt = $conn->prepare("INSERT INTO csp_activities (Title, activity_date, Description) VALUES (?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    exit("Prepare statement failed: " . $conn->error);
}

$stmt->bind_param("sss", $title, $activity_date, $description);

if ($stmt->execute()) {
    echo "CSP activity uploaded successfully!";
} else {
    http_response_code(500);
    echo "Error inserting CSP activity: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
