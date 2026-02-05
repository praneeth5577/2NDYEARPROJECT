<?php
// Database configuration
$host = "localhost";
$username = "root"; // replace if your username is different
$password = "";     // replace if your password is set
$dbname = "quickindia";

// Create a database connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect POST data safely
$pickup_location = $conn->real_escape_string($_POST['from']);
$destination = $conn->real_escape_string($_POST['to']);
$date = $_POST['date'];
$time = $_POST['time'];
$passengers = (int) $_POST['passengers'];

// Insert into database
$sql = "INSERT INTO cab_bookings (pickup_location, destination, date, time, passengers)
        VALUES ('$pickup_location', '$destination', '$date', '$time', $passengers)";

if ($conn->query($sql) === TRUE) {
    echo "<h2 style='text-align:center;color:green;'>Booking successful!</h2>";
    header("Location: book now.html");
        exit();
} else {
    echo "<h2 style='text-align:center;color:red;'>Error: " . $conn->error . "</h2>";
}

$conn->close();
?>
