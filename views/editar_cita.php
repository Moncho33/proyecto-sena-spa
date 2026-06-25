<?php

// Conexión a la base de datos
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

// Obtener el ID de la cita desde la URL
$id = $_GET["id"];

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Capturamos los nuevos datos
    $cliente_id = $_POST["cliente_id"];
    $servicio_id = $_POST["servicio_id"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];

    // Actualizamos la cita
    $stmt = $conn->prepare(
        "UPDATE citas
         SET cliente_id=?, servicio_id=?, fecha=?, hora=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "iissi",
        $cliente_id,
        $servicio_id,
        $fecha,
        $hora,
        $id
    );

    $stmt->execute();

    // Regresar a la lista de citas
    header("Location: lista_citas.php");
    exit;
}

// Obtener la cita actual
$stmt = $conn->prepare(
    "SELECT * FROM citas WHERE id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$cita = $result->fetch_assoc();

// Obtener clientes para el select
$clientes = $conn->query(
    "SELECT * FROM clientes"
);

// Obtener servicios para el select
$servicios = $conn->query(
    "SELECT * FROM servicios"
);

?>

<h2>Editar Cita</h2>

<form method="POST">

    <label>Cliente:</label>
    <select name="cliente_id" required>

        <?php while($cliente = $clientes->fetch_assoc()) { ?>

            <option
                value="<?php echo $cliente['id']; ?>"
                <?php
                if($cliente['id'] == $cita['cliente_id']){
                    echo "selected";
                }
                ?>
            >
                <?php echo $cliente['nombre']; ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Servicio:</label>
    <select name="servicio_id" required>

        <?php while($servicio = $servicios->fetch_assoc()) { ?>

            <option
                value="<?php echo $servicio['id']; ?>"
                <?php
                if($servicio['id'] == $cita['servicio_id']){
                    echo "selected";
                }
                ?>
            >
                <?php echo $servicio['nombre']; ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Fecha:</label>
    <input
        type="date"
        name="fecha"
        value="<?php echo $cita['fecha']; ?>"
        required
    >

    <br><br>

    <label>Hora:</label>
    <input
        type="time"
        name="hora"
        value="<?php echo $cita['hora']; ?>"
        required
    >

    <br><br>

    <button type="submit">
        Actualizar Cita
    </button>

</form>