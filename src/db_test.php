<?php
$conn = new mysqli(
    "db",
    "teo",
    "teo123",
    "teo_db"     
);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "¡Conexión establecida con MySQL!";
?>
