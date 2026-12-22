<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "csp_and_internship";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize form data
$title = mysqli_real_escape_string($conn, $_POST['title']);
$company = mysqli_real_escape_string($conn, $_POST['company']);
$date = $_POST['date'];
$description = mysqli_real_escape_string($conn, $_POST['description']);

// Insert data into the internships table
$sql = "INSERT INTO internships (title, company, DOS, description)
        VALUES ('$title', '$company', '$date', '$description')";

if ($conn->query($sql) === TRUE) {
  echo "Internship uploaded successfully!";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
