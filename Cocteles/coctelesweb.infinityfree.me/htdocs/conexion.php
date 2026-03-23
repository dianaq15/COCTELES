<?php
$host = "sql311.infinityfree.com";
$user = "if0_41208741";
$password = "FIVBF5mGpx4";
$db = "if0_41208741_tienda_web";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>