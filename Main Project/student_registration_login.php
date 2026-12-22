<?php
session_start();
include 'connect.php';

// Helper function for redirecting with errors
function redirectWithError($message, $location = 'login.html') {
    $_SESSION['error'] = $message;
    header("Location: $location");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    // Registration flow
    if (isset($_POST['First_Name']) && isset($_POST['Confirm_password'])) {
        $first_name = trim($_POST["First_Name"]);
        $last_name = trim($_POST["Last_Name"]);
        $phone = trim($_POST["Phone_No"]);
        $gender = $_POST["gender"] ?? '';
        $dob = $_POST["DOB"] ?? '';
        $confirm_password = trim($_POST["Confirm_password"]);

        // Validate input
        if (empty($first_name) || empty($email) || empty($password)) {
            redirectWithError("All fields are required");
        }

        if ($password !== $confirm_password) {
            redirectWithError("Passwords do not match");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            redirectWithError("Invalid email format");
        }

        // Check if email exists
        $stmt = $conn->prepare("SELECT Student_ID FROM students_registration_login WHERE Email = ?");
        if (!$stmt) {
            error_log("Database error: " . $conn->error);
            redirectWithError("Registration temporarily unavailable");
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();
            redirectWithError("Email already registered");
        }
        $stmt->close();

        // Store the password as plaintext (not recommended)
        $plaintext_password = $password;

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO students_registration_login 
                              (First_Name, Last_Name, Email, Phone_No, Gender, DOB, Password) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            error_log("Database error: " . $conn->error);
            redirectWithError("Registration failed");
        }

        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $gender, $dob, $plaintext_password);

        if ($stmt->execute()) {
            $student_id = $stmt->insert_id;
            
            // Regenerate session ID to prevent fixation
            session_regenerate_id(true);
            
            $_SESSION["Student_ID"] = $student_id;
            $_SESSION["student_email"] = $email;
            $_SESSION["student_name"] = "$first_name $last_name";
            $_SESSION["last_activity"] = time();
            
            $stmt->close();
            header("Location: Student-Dashboard.html");
            exit();
        } else {
            error_log("Registration failed: " . $stmt->error);
            $stmt->close();
            redirectWithError("Registration failed");
        }
    }
    // Login flow
    else {
        if (empty($email) || empty($password)) {
            redirectWithError("Please enter both email and password");
        }

        $stmt = $conn->prepare("SELECT Student_ID, First_Name, Last_Name, Password 
                              FROM students_registration_login 
                              WHERE Email = ?");
        if (!$stmt) {
            error_log("Database error: " . $conn->error);
            redirectWithError("Login temporarily unavailable");
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($student_id, $first_name, $last_name, $stored_password);
            $stmt->fetch();
            $stmt->close();

            // Compare password directly (plaintext comparison)
            if ($password === $stored_password) {
                // Regenerate session ID to prevent fixation
                session_regenerate_id(true);
                
                $_SESSION["Student_ID"] = $student_id;
                $_SESSION["student_email"] = $email;
                $_SESSION["student_name"] = "$first_name $last_name";
                $_SESSION["last_activity"] = time();
                
                header("Location: Student-Dashboard.html");
                exit();
            } else {
                redirectWithError("Incorrect email or password");
            }
        } else {
            $stmt->close();
            redirectWithError("Incorrect email or password");
        }
    }
}

$conn->close();
?>