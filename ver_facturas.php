<?php
include 'includes/auth.php';
include 'includes/conexion.php';

$resultado = $conn->query("
    SELECT f.id, f.numero_recibo, f.fecha, c.nombre AS cliente, f.total 
    FROM facturas f
    JOIN clientes c ON f.cliente_id = c.id
    ORDER BY f.fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Facturas - La Rubia</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>Facturas Registradas</h1>
        <table border="1" cellpadding="5">
            <tr>
                <th>Recibo</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Opciones</th>
            </tr>
            <?php while ($fila = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $fila["numero_recibo"]; ?></td>
                <td><?php echo $fila["fecha"]; ?></td>
                <td><?php echo $fila["cliente"]; ?></td>
                <td>RD$ <?php echo number_format($fila["total"], 2); ?></td>
                <td>
                    <a href="imprimir_recibo.php?id=<?php echo $fila["id"]; ?>">🖨️</a>
                    <a href="editar_factura.php?id=<?php echo $fila["id"]; ?>">✏️</a>
                    <a href="eliminar_factura.php?id=<?php echo $fila["id"]; ?>" onclick="return confirm('¿Eliminar esta factura?')">🗑️</a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="dashboard.php">Volver</a>
    </div>
</body>
</html>
