<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

$sql = "SELECT id, nombre, telefono FROM clientes ORDER BY nombre";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="css/estilos.css">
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

    <h1 class="titulo-seccion">Clientes registrados</h1>
    <?php if (isset($_GET["error"])) { ?>
    <p class="mensaje-cita mensaje-cita-error">
        No se puede eliminar el cliente porque tiene citas registradas.
    </p>
<?php } ?>

<?php if (isset($_GET["eliminado"])) { ?>
    <p class="mensaje-cita mensaje-cita-exito">
        Cliente eliminado correctamente.
    </p>
<?php } ?>
    <p>Listado de clientes almacenados en el sistema.</p>

    <div class="tabla-admin-contenedor">

        <?php if ($result->num_rows > 0) { ?>

        <table class="tabla-admin">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

            <?php while($row = $result->fetch_assoc()) { ?>

                <tr>

                    <td><?php echo $row["id"]; ?></td>

                    <td><?php echo htmlspecialchars($row["nombre"]); ?></td>

                    <td><?php echo htmlspecialchars($row["telefono"]); ?></td>

                    <td>

                        <a class="btn-tabla"
                           href="editar_cliente.php?id=<?php echo $row["id"]; ?>">
                           Editar
                        </a>

                        |

                        <a class="btn-tabla btn-tabla-eliminar"
                           href="eliminar_cliente.php?id=<?php echo $row["id"]; ?>"
                           onclick="return confirm('¿Eliminar este cliente?');">
                           Eliminar
                        </a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

        <?php } else { ?>

            <p class="mensaje-cita">
                No existen clientes registrados.
            </p>

        <?php } ?>

    </div>

    <a href="panel.php" class="boton btn-volver-panel">
        Volver al panel
    </a>

</main>

</body>
</html>