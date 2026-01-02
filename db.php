<?php
// $host = "localhost";
// $user = "np03cs4a240164";
// $password = "f2Buzsx3gm";
// $database = "np03cs4a240164";

$host = "localhost";
$user = "root";
$password = "";
$database = "np03cs4a240164";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
