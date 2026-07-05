<!-- CONNECTING TO MYSQL database in php -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iot_db";

//create connection
$conn = new mysqli($servername ,$username, $password, $dbname);

//check connection
if($conn->connect_error) {
    die("connectionfailed: " . $conn->connect_error);
}

//echo "connected";
//getting data from database
$sql = "SELECT * FROM sensor_data ORDER BY time_in DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE htm>
<htm>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content= "width=device-width, initial-scale=1">
    <title>IOT PROJECT</title>
    <link rel="stylesheet" href="index.css">
</head>
<body style="background: grey;">
    <div class="div1" style="text-align: center;">
        <?php
    echo "learn how to work with IOT";
    ?>
    </div>
    <h1 style="background-color: black; color: yellow; text-align: center;">
            DATA FROM DATABES </h1>
        
            
    <table class="table" border="1">
        <tr>
            <th>Temperature reading</th>
            <th>Time_in</th>
        </tr>
        <tr>
            <td> 30</td>
            <td>2025-02-20 15:59:28</td>

        </tr>


       <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["temp_data"]."</td><td>".$row["time_in"]."</td></tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No sensor data found</td></tr>";
        }
        ?> 
    </table>


</body>
</html>