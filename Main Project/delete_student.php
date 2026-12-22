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
    
    // Check if ID is provided
    if (!isset($input['id']) || empty($input['id'])) {
        throw new Exception("Student ID is required");
    }

    $id = $conn->real_escape_string($input['id']);
    
    // Prepare and execute delete query
    $sql = "DELETE FROM students_registration_login WHERE Student_ID = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        // Check if any row was actually deleted
        if ($conn->affected_rows > 0) {
            echo json_encode(['success' => 'Student deleted successfully']);
        } else {
            throw new Exception("No student found with the provided ID");
        }
    } else {
        throw new Exception("Error deleting student: " . $conn->error);
    }

    $conn->close();
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>