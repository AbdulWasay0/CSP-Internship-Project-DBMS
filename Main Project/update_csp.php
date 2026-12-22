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

    // Get the JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Check if required fields are provided
    if (!isset($input['id']) || empty($input['id'])) {
        throw new Exception("CSP ID is required");
    }
    if (!isset($input['title']) || empty($input['title'])) {
        throw new Exception("Title is required");
    }
    if (!isset($input['activity_date']) || empty($input['activity_date'])) {
        throw new Exception("Activity date is required");
    }
    if (!isset($input['description']) || empty($input['description'])) {
        throw new Exception("Description is required");
    }

    // Sanitize inputs
    $id = $conn->real_escape_string($input['id']);
    $title = $conn->real_escape_string($input['title']);
    $activity_date = $conn->real_escape_string($input['activity_date']);
    $description = $conn->real_escape_string($input['description']);
    
    // Prepare and execute update query
    $sql = "UPDATE csp_activities SET Title = '$title', activity_date = '$activity_date', Description = '$description' WHERE CSP_id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        // Check if any row was actually updated
        if ($conn->affected_rows > 0) {
            echo json_encode(['success' => 'CSP activity updated successfully']);
        } else {
            throw new Exception("No CSP activity found with the provided ID");
        }
    } else {
        throw new Exception("Error updating CSP activity: " . $conn->error);
    }

    $conn->close();
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>