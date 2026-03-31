<?php
// sql gedoe denk ik

$dbServername = "127.0.0.1";
$dbUsername = "root";
$dbPassword = "";
$dbDatabase = "steptember";

//conectie

$conn = new mysqli($dbServername, $dbUsername, $dbPassword, $dbDatabase);


//controleert verbinding

if ($conn->connect_error)
{
    die("connectie mislukt: " . $conn->connect_error);
}






?>
