<?php
include("../Car.php");
include("../connection/connection.php");


Car::post($connection, ["name" => "Mazda", "year" => "2022", "color" => "Red"]);
echo Car::find($connection, 1);
echo Car::findAll($connection);
$car = Car::find($connection, 1);
$car->setName("Mazda CX-5");
$car->setColor("Blue");

//i didnt know how to call the update :(
$car = Car::find($connection, 1);
if ($car) $car->delete($connection);
