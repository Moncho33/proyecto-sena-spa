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
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Lista de citas</title>
</head>
<body>
    <header class="encabezado">
        <div class="logo">
            <img src="img/logo-er.png.jpeg" alt="Logo">
            <div>
                <h1>Elisa Rojas</h1>
                <p>Centro de Belleza profesional</p>
            </div>
        </div>

        <nav class="menu">
            <a href="index.html">Inicio</a>
            <a href="servicios.html">Servicios</a>
            <a href="galeria.html">Galería</a>
            <a href="contacto.html">Contacto</a>
            <a href="citas.php">Citas</a>
            <a href="panel.php">Panel</a>
        </nav>
    </header>

    <main class="pagina-servicios">
        <h1 class="titulo-seccion">Lista de citas</h1>
        <p>Citas registradas en el sistema</p>

        <div class="tabla-admin-contenedor">
            <?php if ($result->num_rows > 0) { ?>
                <table class="tabla-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Servicio</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["cliente"]); ?></td>
                                <td><?php echo htmlspecialchars($row["servicio"]); ?></td>
                                <td><?php echo $row["fecha"]; ?></td>
                                <td><?php echo $row["hora"]; ?></td>
                                <td>
                                    <a class="btn-tabla" href="editar_cita.php?id=<?php echo $row["id"]; ?>">Editar</a>
                                    |
                                    <a class="btn-tabla btn-tabla-eliminar"
                                       href="eliminar_cita.php?id=<?php echo $row["id"]; ?>"
                                       onclick="return confirm('¿Eliminar esta cita?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <p class="mensaje-cita">No hay citas registradas todavía.</p>
            <?php } ?>
        </div>

        <a href="panel.php" class="boton btn-volver-panel">Volver al panel</a>
    </main>
</body>
</html>
