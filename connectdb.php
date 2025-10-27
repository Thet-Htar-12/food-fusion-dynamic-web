<?php 
$severname = "localhost";
$username = "root";
$password = "";
$dbname = "foodfusiondb";

$conn = new mysqli($severname, $username, $password, $dbname);
if($conn->connect_error){
    echo "Connection Failed";
}
?>