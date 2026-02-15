<?php
// $servername = "localhost";
// $username = "root";
// $password = ""; 
// $dbname = "mobile_api_test";

$servername = "localhost";
$username = "chika.amanna";
$password = "69Captain#"; 
$dbname = "mobileapps_2026B_chika_amanna";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connection failed"]));
}
?>