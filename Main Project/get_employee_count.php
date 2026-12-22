<?php
$connection = new mysqli("localhost", "root", "", "csp_and_internship");

if ($connection->connect_error) {
  die(json_encode(["error" => "Connection failed"]));
}

$sql = "SELECT COUNT(*) AS total FROM faculty_profile";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

echo json_encode(["employees" => $row["total"]]);
$connection->close();
?>