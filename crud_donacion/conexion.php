<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donalimento";

// Crea la conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Revisa la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>