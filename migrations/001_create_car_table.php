<?php
include ("../connection/connection.php");


$sql="CREATE TABLE IF NOT EXISTS cars(
id int AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(255),
color VARCHAR(255),
year int

)";
$query = $connection -> prepare($sql);
$query -> execute();
echo "created successfully";

?>