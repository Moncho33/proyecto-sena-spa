<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

$sql = "
SELECT
    c.id,
    cl.nombre AS cliente,
    s.nombre AS servicio,
    c.fecha,
    c.hora
FROM citas c
INNER JOIN clientes cl ON c.cliente_id = cl.id
INNER JOIN servicios s ON c.servicio_id = s.id
ORDER BY c.fecha, c.hora
";

$result = $conn->query($sql);
?>

<h2>Lista de Citas</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Servicio</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo $row["cliente"]; ?></td>
    <td><?php echo $row["servicio"]; ?></td>
    <td><?php echo $row["fecha"]; ?></td>
    <td><?php echo $row["hora"]; ?></td>
    <td>
    <a href="editar_cita.php?id=<?php echo $row['id']; ?>">
        Editar
    </a>
</td>

<td>
    <a href="eliminar_cita.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('¿Eliminar esta cita?');">
        Eliminar
    </a>
</td>
</tr>
<?php } ?>

</table>