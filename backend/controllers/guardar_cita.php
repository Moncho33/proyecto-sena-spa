<?php
require_once __DIR__ . "/../../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../frontend/citas.php");
    exit;
}

$conn = conectar();

$nombre = trim($_POST["nombre"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$servicio_id = (int) ($_POST["servicio_id"] ?? 0);
$fecha = $_POST["fecha"] ?? "";
$hora = $_POST["hora"] ?? "";

if ($nombre === "" || $telefono === "" || $servicio_id <= 0 || $fecha === "" || $hora === "") {
    header("Location: ../../frontend/citas.php?error=1");
    exit;
}

$stmt = $conn->prepare("SELECT id FROM clientes WHERE telefono = ?");
$stmt->bind_param("s", $telefono);
$stmt->execute();
$result = $stmt->get_result();
$cliente = $result->fetch_assoc();

if ($cliente) {
    $cliente_id = (int) $cliente["id"];
} else {
    $stmt = $conn->prepare("INSERT INTO clientes (nombre, telefono) VALUES (?, ?)");
    $stmt->bind_param("ss", $nombre, $telefono);

    if (!$stmt->execute()) {
        header("Location: ../../frontend/citas.php?error=1");
        exit;
    }

    $cliente_id = (int) $conn->insert_id;
}

$stmt = $conn->prepare(
    "INSERT INTO citas (cliente_id, servicio_id, fecha, hora) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiss", $cliente_id, $servicio_id, $fecha, $hora);

if (!$stmt->execute()) {
    header("Location: ../../frontend/citas.php?error=1");
    exit;
}

header("Location: ../../frontend/citas.php?ok=1");
exit;
