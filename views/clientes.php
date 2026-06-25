<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();
?>

<h2>Clientes</h2>

<form method="POST" action="../api/clientes.php">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="telefono" placeholder="Teléfono" required>
    <button type="submit">Guardar</button>
</form>

<hr>

<?php
$result = $conn->query("SELECT * FROM clientes");

while ($row = $result->fetch_assoc()) {
    echo $row["id"] . " - " . $row["nombre"] . " - " . $row["telefono"] .
    " | <a href='editar.php?id=" . $row["id"] . "'>Editar</a>" .
    " | <a href='eliminar_cita.php?id=" . $row["id"] . "'>Eliminar</a>" .
    "<br>";
}
?>