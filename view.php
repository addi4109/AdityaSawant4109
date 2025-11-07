<?php
include 'connect.php'; // Connects to aditya DB

$sql = "SELECT * FROM contacts";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Contact Messages</h2>";
  echo "<table border='1' cellpadding='8' cellspacing='0'>";
  echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th></tr>";

  while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["name"] . "</td>";
    echo "<td>" . $row["email"] . "</td>";
    echo "<td>" . $row["message"] . "</td>";
    echo "</tr>";
  }

  echo "</table>";
} else {
  echo "No messages found.";
}

$conn->close();
?>
