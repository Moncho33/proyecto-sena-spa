<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: clientes.php");
    exit;
}

// Verificar si el cliente tiene citas registradas
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM citas WHERE cliente_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$fila = $result->fetch_assoc();

if ($fila["total"] > 0) {
    // No permitir eliminar si tiene citas
    header("Location: clientes.php?error=1");
    exit;
}

// Si no tiene citas, eliminar el cliente
$stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: clientes.php?eliminado=1");
exit;