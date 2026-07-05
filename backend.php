<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
$servername = "localhost"; // The database is on the same server
$username = "root"; // Default MySQL username
$password = ""; // Default MySQL password
$dbname = "iot_db"; // Database name

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve sensor data from the URL
$sensorData = isset($_GET['sensor1']) ? $_GET['sensor1'] : '';


// Insert data into MySQL database
$sql = "INSERT INTO sensor_data (temp_data) VALUES ($sensorData)";

if ($conn->query($sql) === TRUE) {
    echo "Data posted successfully"; // Send response back to Arduino
} else {
    echo "Error: " . $conn->error;
}

$conn->close(); // Close the database connection
?>
