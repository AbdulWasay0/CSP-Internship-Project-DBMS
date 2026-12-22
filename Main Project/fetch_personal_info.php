<?php
session_start();
require_once 'connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['Student_ID'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$student_id = $_SESSION['Student_ID'];

try {
   
    
    // Get personal info from registration table
    $stmt = $pdo->prepare("
        SELECT CONCAT(First_Name, ' ', Last_Name) AS full_name, 
               Email AS email, 
               DateofBirth AS dob
        FROM student_registration_login 
        WHERE Student_ID = ?
    ");
    $stmt->execute([$student_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($data) {
        // Add phone field as empty since it's not in the registration table
        $data['phone'] = '';
        
        echo json_encode([
            'success' => true,
            'data' => $data,
            'submitted' => (bool)$submitted
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>