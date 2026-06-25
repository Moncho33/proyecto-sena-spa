<?php
// Incluye la conexión a la base de datos
require_once __DIR__ . "/../config/database.php";

// Llamamos la función que conecta a MySQL
$conn = conectar();

// Consulta SQL para traer todos los clientes
$sql = "SELECT * FROM clientes";

// Ejecutamos la consulta
$result = $conn->query($sql);
?>

<!-- Título de la sección -->
<h2>Lista de Clientes</h2>

<?php
// Verificamos si hay resultados
if ($result->num_rows > 0) {

    // Recorremos cada fila de la tabla
    while ($row = $result->fetch_assoc()) {

        // Mostramos cada cliente
        echo "ID: " . $row["id"] .
     " | Nombre: " . $row["nombre"] .
     " | Teléfono: " . $row["telefono"] .
     " | <a href='views/editar.php?id=" . $row["id"] . "'>Editar</a>" .
     "<br>";
     echo "ID: " . $row["id"] .
     " | Nombre: " . $row["nombre"] .
     " | Teléfono: " . $row["telefono"] .
     " | <a href='views/editar.php?id=" . $row["id"] . "'>Editar</a>" .
     " | <a href='views/eliminar_cita.php?id=" . $row["id"] . "' onclick='return confirm(\"¿Seguro?\")'>Eliminar</a>" .
     "<br>";
    }

} else {
    // Si no hay datos en la tabla
    echo "No hay clientes registrados";
}
?>