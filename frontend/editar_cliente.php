<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: clientes.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"]);
    $telefono = trim($_POST["telefono"]);

    $stmt = $conn->prepare(
        "UPDATE clientes SET nombre=?, telefono=? WHERE id=?"
    );

    $stmt->bind_param("ssi", $nombre, $telefono, $id);

    $stmt->execute();

    header("Location: clientes.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM clientes WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$cliente = $stmt->get_result()->fetch_assoc();

if (!$cliente) {
    header("Location: clientes.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cliente</title>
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

<main class="pagina-citas">

    <h1 class="titulo-seccion">Editar cliente</h1>
    <h3>Modifica la información del cliente</h3>

    <div class="div-formularios-contacto">

        <form method="POST" class="form-contacto">

            <input
                type="text"
                name="nombre"
                value="<?php echo htmlspecialchars($cliente["nombre"]); ?>"
                required
            >

            <input
                type="text"
                name="telefono"
                value="<?php echo htmlspecialchars($cliente["telefono"]); ?>"
                required
            >

            <button type="submit">
                Actualizar cliente
            </button>

        </form>

    </div>

    <a href="clientes.php" class="boton btn-volver-panel">
        Volver a clientes
    </a>

</main>

</body>
</html>