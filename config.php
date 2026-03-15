<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "fithub";
$port = 3307;  

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

?>