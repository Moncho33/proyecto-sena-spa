<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();
$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM citas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: lista_citas.php");
exit;
