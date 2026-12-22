<?php
session_start();

// Database connection
$host = "localhost";
$user = "root"; // Change if you use a different MySQL user
$password = ""; // Change if your MySQL has a password
$dbname = "csp_and_internship";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize inputs
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Simple validation
if (empty($email) || empty($password)) {
    echo "Please fill in both fields.";
    exit;
}

// Fetch credentials from DB
$sql = "SELECT * FROM admin_credentials WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();

    // For plain text password comparison (not recommended for production)
    if ($password === $admin['password']) {
        $_SESSION['admin_email'] = $admin['Email'];
        // Redirect to admin dashboard
        header("Location: admin-dashboard.html");
        exit;
    } else {
        echo "Incorrect password.";
    }
} else {
    echo "Admin email not found.";
}

$conn->close();
?>
