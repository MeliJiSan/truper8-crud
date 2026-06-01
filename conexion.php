<?php
$servername = "localhost";
$username = "dev_user";
$password = "User*2026";
$dbname = "truper8";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
