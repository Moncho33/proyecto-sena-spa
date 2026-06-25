<?php
// Conectar a la base de datos
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

// Consultar todos los servicios
$result = $conn->query("SELECT * FROM servicios");
?>

<h2>Servicios</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Duración (min)</th>
    </tr>

<?php
while ($row = $result->fetch_assoc()) {
?>
    <tr>
        <td><?php echo $row["id"]; ?></td>
        <td><?php echo $row["nombre"]; ?></td>
        <td><?php echo $row["precio"]; ?></td>
        <td><?php echo $row["duracion"]; ?></td>
    </tr>
<?php
}
?>
</table>