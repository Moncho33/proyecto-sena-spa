<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();
$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: lista_citas.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cliente_id = (int) $_POST["cliente_id"];
    $servicio_id = (int) $_POST["servicio_id"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];

    $stmt = $conn->prepare(
        "UPDATE citas SET cliente_id=?, servicio_id=?, fecha=?, hora=? WHERE id=?"
    );
    $stmt->bind_param("iissi", $cliente_id, $servicio_id, $fecha, $hora, $id);
    $stmt->execute();

    header("Location: lista_citas.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM citas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();

if (!$cita) {
    header("Location: lista_citas.php");
    exit;
}

$clientes = $conn->query("SELECT * FROM clientes ORDER BY nombre");
$servicios = $conn->query("SELECT * FROM servicios ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Editar cita</title>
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
        <h1 class="titulo-seccion">Editar cita</h1>
        <h3>Modifica los datos de la cita #<?php echo $id; ?></h3>

        <div class="div-formularios-contacto">
            <form method="POST" class="form-contacto">
                <select name="cliente_id" required>
                    <?php while ($cliente = $clientes->fetch_assoc()) { ?>
                        <option value="<?php echo $cliente["id"]; ?>"
                            <?php if ($cliente["id"] == $cita["cliente_id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($cliente["nombre"]); ?>
                        </option>
                    <?php } ?>
                </select>

                <select name="servicio_id" required>
                    <?php while ($servicio = $servicios->fetch_assoc()) { ?>
                        <option value="<?php echo $servicio["id"]; ?>"
                            <?php if ($servicio["id"] == $cita["servicio_id"]) echo "selected"; ?>>
                            <?php echo htmlspecialchars($servicio["nombre"]); ?>
                        </option>
                    <?php } ?>
                </select>

                <input type="date" name="fecha" value="<?php echo $cita["fecha"]; ?>" required>
                <input type="time" name="hora" value="<?php echo $cita["hora"]; ?>" required>
                <button type="submit">Actualizar cita</button>
            </form>
        </div>

        <a href="lista_citas.php" class="boton btn-volver-panel">Volver a la lista</a>
    </main>
</body>
</html>
