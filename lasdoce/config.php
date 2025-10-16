<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "jerome";

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
session_start();
?>
