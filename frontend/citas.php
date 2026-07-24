<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();
$servicios = $conn->query("SELECT id, nombre FROM servicios ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Citas</title>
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

    <main class="pagina-citas">
        <h1 class="titulo-seccion">AGENDA TU CITA</h1>
        <h3>Aquí puedes agendar tu cita</h3>

        <?php if (isset($_GET["ok"])) { ?>
            <p class="mensaje-cita mensaje-cita-exito">Tu cita fue registrada correctamente.</p>
        <?php } ?>

        <?php if (isset($_GET["error"])) { ?>
            <p class="mensaje-cita mensaje-cita-error">No se pudo guardar la cita. Revisa los datos e intenta de nuevo.</p>
        <?php } ?>

        <div class="div-formularios-contacto">
            <form action="../backend/controllers/guardar_cita.php" method="POST" class="form-contacto">
                <input type="text" name="nombre" placeholder="Ingresa tu nombre" required>
                <input type="tel" name="telefono" placeholder="Ingresa tu número celular" required>
                <select name="servicio_id" required>
                    <option value="" disabled selected>Elige tu servicio</option>
                    <?php while ($servicio = $servicios->fetch_assoc()) { ?>
                        <option value="<?php echo $servicio["id"]; ?>">
                            <?php echo htmlspecialchars($servicio["nombre"]); ?>
                        </option>
                    <?php } ?>
                </select>
                <input type="date" name="fecha" required>
                <input type="time" name="hora" required>
                <button type="submit">Agenda Ahora</button>
            </form>
        </div>
    </main>
</body>
</html>
