<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "reserve_car_training";

$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){
    echo "Connection failed : " . $conn->connect_error; 
}

$conn->set_charset("utf8");

?>