<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "csp_and_internship";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, title, company, DOS, description FROM internships";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo '<div class="internship-item" data-id="' . $row['id'] . '">
            <p><strong>Title:</strong> <span class="title">' . htmlspecialchars($row['title']) . '</span></p>
            <p><strong>Company:</strong> <span class="company">' . htmlspecialchars($row['company']) . '</span></p>
            <p><strong>Date:</strong> <span class="date">' . $row['DOS'] . '</span></p>
            <p><strong>Description:</strong> <span class="description">' . htmlspecialchars($row['description']) . '</span></p>
            <button class="btn edit" onclick="toggleEdit(this)">Edit</button>
            <div class="edit-form" style="display:none;">
              <input type="text" class="edit-title" value="' . htmlspecialchars($row['title']) . '" />
              <input type="text" class="edit-company" value="' . htmlspecialchars($row['company']) . '" />
              <input type="date" class="edit-date" value="' . $row['DOS'] . '" />
              <textarea class="edit-description">' . htmlspecialchars($row['description']) . '</textarea>
              <button onclick="saveEdit(this)">Save</button>
            </div>
          </div>';
  }
} else {
  echo "<p>No internships found.</p>";
}
$conn->close();
?>