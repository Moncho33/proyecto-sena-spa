<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];

    $stmt = $conn->prepare("INSERT INTO clientes (nombre, telefono) VALUES (?, ?)");
    $stmt->bind_param("ss", $nombre, $telefono);
    $stmt->execute();
}

header("Location: ../index.php");
exit;
?>