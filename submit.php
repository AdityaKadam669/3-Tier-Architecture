<?php
// Database connection details
$servername = "localhost";      // or your RDS endpoint if on AWS
$username   = "root";           // change to your DB username
$password   = "";               // change to your DB password
$dbname     = "MyDatabase";     // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data
$name = $_POST['name'] ?? '';
$city = $_POST['city'] ?? '';

if ($name && $city) {
    // Prepare SQL statement (to avoid SQL injection)
    $stmt = $conn->prepare("INSERT INTO users (name, city) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $city);

    if ($stmt->execute()) {
        echo "<h2>✅ Data inserted successfully!</h2>";
        echo "<p>Name: " . htmlspecialchars($name) . "<br>City: " . htmlspecialchars($city) . "</p>";
        echo "<a href='index.html'>Go Back</a>";
    } else {
        echo "❌ Error inserting data: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "⚠️ Please fill all fields.";
}

$conn->close();
?>
