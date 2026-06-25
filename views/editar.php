<?php
// Conectamos a la base de datos
require_once __DIR__ . "/../config/database.php";
$conn = conectar();

// Obtenemos el ID que viene por URL
$id = $_GET["id"];

// Si el formulario fue enviado (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibimos datos del formulario
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];

    // Consulta UPDATE (actualizar datos)
    $sql = "UPDATE clientes 
            SET nombre='$nombre', telefono='$telefono' 
            WHERE id=$id";

    // Ejecutamos la actualización
    $conn->query($sql);

    // Redirigimos al inicio
    header("Location: ../index.php");
    exit;
}

// Traemos los datos actuales del cliente
$result = $conn->query("SELECT * FROM clientes WHERE id=$id");
$cliente = $result->fetch_assoc();
?>

<h2>Editar Cliente</h2>

<!-- Formulario con datos precargados -->
<form method="POST">
    <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>
    <input type="text" name="telefono" value="<?php echo $cliente['telefono']; ?>" required>
    <button type="submit">Actualizar</button>
</form>