<?php
// Solo indicamos que esta página usa PHP (por ahora no consulta la BD)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilos.css">
    <title>Panel administrativo</title>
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
        <h1 class="titulo-seccion">Panel administrativo</h1>
        <p>Gestiona citas, clientes y servicios desde aquí</p>

        <div class="panel-admin">
            <a href="citas.php" class="panel-admin-card">
                <h3>Crear cita</h3>
                <p>Formulario público de agendamiento</p>
            </a>

            <!-- En el paso 2 crearemos lista_citas.php -->
            <a href="lista_citas.php" class="panel-admin-card">
                <h3>Ver citas</h3>
                <p>Listar, editar y eliminar citas</p>
            </a>

            <!-- Paso 4 -->
            <a href="clientes.php" class="panel-admin-card">
                <h3>Clientes</h3>
                <p>Registrar y administrar clientes</p>
            </a>

            <!-- Paso 5 -->
            <a href="servicios_admin.php" class="panel-admin-card">
                <h3>Servicios</h3>
                <p>Administrar servicios del salón</p>
            </a>
        </div>
    </main>

</body>
</html>