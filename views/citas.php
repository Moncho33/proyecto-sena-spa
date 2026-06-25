<?php
require_once __DIR__ . "/../config/database.php";

$conn = conectar();

// Obtener clientes
$clientes = $conn->query("SELECT * FROM clientes");

// Obtener servicios
$servicios = $conn->query("SELECT * FROM servicios");
?>

<h2>Registrar Cita</h2>

<form method="POST" action="../api/citas.php">

    <label>Cliente:</label>
    <select name="cliente_id" required>
        <?php while($cliente = $clientes->fetch_assoc()) { ?>
            <option value="<?php echo $cliente['id']; ?>">
                <?php echo $cliente['nombre']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Servicio:</label>
    <select name="servicio_id" required>
        <?php while($servicio = $servicios->fetch_assoc()) { ?>
            <option value="<?php echo $servicio['id']; ?>">
                <?php echo $servicio['nombre']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <br><br>

    <label>Hora:</label>
    <input type="time" name="hora" required>

    <br><br>

    <button type="submit">Guardar Cita</button>

</form>