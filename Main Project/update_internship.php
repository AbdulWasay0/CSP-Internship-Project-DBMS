<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "csp_and_internship";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$id = $_POST['id'];
$title = mysqli_real_escape_string($conn, $_POST['title']);
$company = mysqli_real_escape_string($conn, $_POST['company']);
$date = $_POST['date'];
$description = mysqli_real_escape_string($conn, $_POST['description']);

$sql = "UPDATE internships 
        SET title='$title', company='$company', DOS='$date', description='$description' 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
  echo "success";
} else {
  echo "error";
}

$conn->close();
?>
