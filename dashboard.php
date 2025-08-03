<?php include 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - La Rubia</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>La Rubia</h1>
        <p>Bienvenido, <?php echo $_SESSION["usuario"]; ?>.</p>

        <div class="botonera">
            <a href="registrar_factura.php" class="btn btn-accion">📝 Registrar Factura</a>
            <a href="ver_facturas.php" class="btn btn-accion">📄 Ver Facturas</a>
            <a href="reporte_diario.php" class="btn btn-accion">📊 Reporte Diario</a>
            <a href="logout.php" class="btn btn-salir">🔒 Cerrar Sesión</a>
        </div>
    </div>
</body>
</html>
