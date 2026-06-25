<?php

require_once __DIR__ . "/../config/database.php";

$conn = conectar();

$id = $_GET["id"];

$stmt = $conn->prepare(
    "DELETE FROM citas WHERE id=?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: lista_citas.php");
exit;