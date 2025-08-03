 <?php
include 'includes/auth.php';
include 'includes/conexion.php';

$fecha = date('Y-m-d');
$stmt = $conn->prepare("SELECT COUNT(*) AS cantidad, SUM(total) AS total FROM facturas WHERE fecha = ?");
$stmt->bind_param("s", $fecha);
$stmt->execute();
$resultado = $stmt->get_result();
$reporte = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Diario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>Reporte del Día</h1>
        <p><strong>Fecha:</strong> <?php echo $fecha; ?></p>
        <p><strong>Cantidad de facturas:</strong> <?php echo $reporte["cantidad"]; ?></p>
        <p><strong>Total generado:</strong> RD$ <?php echo number_format($reporte["total"] ?? 0, 2); ?></p>
        <br>
        <a href="dashboard.php" class="btn btn-accion">Volver</a>
    </div>
</body>
</html>
