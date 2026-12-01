<?php
$conn = new mysqli("localhost", "appuser", "YOUR_DB_PASSWORD", "demo");

if ($conn->connect_error) {
    die("Connection failed");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);

    if ($name != "") {
        $stmt = $conn->prepare("INSERT INTO students (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $message = "Saved: " . htmlspecialchars($name);
    } else {
        $message = "Please enter a name.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body>
    <h2>Add a Student</h2>

    <form method="POST" action="form.php">
        <input type="text" name="name" placeholder="Enter name" maxlength="50" required>
        <button type="submit">Submit</button>
    </form>

    <p><?php echo $message; ?></p>

    <h3>All Students</h3>

    <?php
    $result = $conn->query("SELECT id, name FROM students");

    while ($row = $result->fetch_assoc()) {
        echo $row["id"] . " - " . htmlspecialchars($row["name"]) . "<br>";
    }

    $conn->close();
    ?>
</body>
</html>
