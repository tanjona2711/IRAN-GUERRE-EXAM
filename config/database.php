<?php

$username = "root";
$password = "";
$dbname = "iran";
$host = "localhost";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("" . $conn->connect_error);
}

// Définir le charset UTF-8
$conn->set_charset("utf8mb4");

// else{
//     print("connected successfully");
// }