<?php

require_once __DIR__ . "/../config/database.php";

$conn = conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cliente_id = $_POST["cliente_id"];
    $servicio_id = $_POST["servicio_id"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];

    $stmt = $conn->prepare(
        "INSERT INTO citas (cliente_id, servicio_id, fecha, hora)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "iiss",
        $cliente_id,
        $servicio_id,
        $fecha,
        $hora
    );

    $stmt->execute();
}

header("Location: ../views/citas.php");
exit;
?>