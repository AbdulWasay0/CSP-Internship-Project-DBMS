<?php
// DB config
$servername = "localhost";
$username = "root"; // change if your MySQL username is different
$password = "";     // change if you have a password
$dbname = "csp_and_internship";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]));
}

// Sanitize and receive input
$full_name = $_POST['full_name'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$semester = $_POST['semester'];
$department = $_POST['department'];
$rollno = $_POST['rollno'];
$gpa = $_POST['gpa'];

// Prepare SQL statement
$sql = "INSERT INTO student_profile (Name, DateOfBirth, Personal_Email, Phone, Semester, Department, Roll_No, CGPA)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssiiiid", $full_name, $dob, $email, $phone, $semester, $department, $rollno, $gpa);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Profile submitted successfully!"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
