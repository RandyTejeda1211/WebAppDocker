<?php

$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola Mundo desde Docker + PHP + MySQL</h1>";

$result = $conn->query("SELECT 'Conexión a MySQL exitosa!' as mensaje");

$row = $result->fetch_assoc();

echo "<p>".$row['mensaje']."</p>";

$conn->close();

?>