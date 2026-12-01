<?php
$conn = new mysqli("localhost", "appuser", "YOUR_DB_PASSWORD", "demo");

if ($conn->connect_error) {
    die("Connection failed");
}

$result = $conn->query("SELECT name FROM students");

while ($row = $result->fetch_assoc()) {
    echo htmlspecialchars($row['name']) . "<br>";
}

$conn->close();
?>
