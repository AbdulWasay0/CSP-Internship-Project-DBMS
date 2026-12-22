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

    // Prepare and execute select query
    $sql = "SELECT CSP_id, Title, activity_date, Description FROM csp_activities";
    $result = $conn->query($sql);

    $csp_activities = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $csp_activities[] = [
                'CSP_id' => $row['CSP_id'],
                'Title' => $row['Title'],
                'activity_date' => $row['activity_date'],
                'Description' => $row['Description']
            ];
        }
    }

    // Output JSON
    echo json_encode($csp_activities);

    $conn->close();

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
?>