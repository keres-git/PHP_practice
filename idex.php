<!-- connecting to mySQL database in php -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_db";

// create connections
$conn = new mysqli($servername, $username, $password, $dbname);

//check connection
if ($conn->connect_error) {
    die("connectionfailed: " . $conn->connect_error);
}
//echo "Connected";
//getting data from the database
$sql = "SELECT * FROM sensor_data ORDER BY time_in DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IOT Project</title>
</head>
<body style="background: grey;">
    <div style="text-align: center;">
        <?php
    echo "Learn how to work with IOT";
    ?>
    </div>
    <h1 style="background-color: black; color; white;
     text-align: center;">Data from the database</h1>
    



    <table border="1">
        <tr>
            <th>Temperature Reading</th>
            <th>Time In</th>
        </tr>

        <tr>
            <td>30</td>
            <td>2025-02-20 15:59:28</td> 
        </tr>
        <tr>
            <td>30</td>
            <td>2025-02-20 15:59:28</td> 
        </tr> 
        

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["temp_data"]."</td></td>".$row["time_in"]."</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>no sensor data found</td></tr>";
        } 
        ?>
    </table>
    
</body>
</html>