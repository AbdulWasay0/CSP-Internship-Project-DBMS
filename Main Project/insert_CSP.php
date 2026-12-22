<?php
header('Content-Type: application/json');

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "csp_and_internship"; // Replace with your actual database name

try {
    // Create database connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Get POST data
    $title = isset($_POST['title']) ? $conn->real_escape_string($_POST['title']) : '';
    $activity_date = isset($_POST['activity_date']) ? $conn->real_escape_string($_POST['activity_date']) : '';
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';

    // Validate input
    if (empty($title) || empty($activity_date) || empty($description)) {
        throw new Exception("All fields are required");
    }

    // Prepare and execute insert query
    $sql = "INSERT INTO csp_activities (Title, activity_date, Description) VALUES ('$title', '$activity_date', '$description')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => 'CSP activity added successfully']);
    } else {
        throw new Exception("Error adding CSP activity: " . $conn->error);
    }

    $conn->close();
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>