 <?php
include 'includes/auth.php';
include 'includes/conexion.php';

if (!isset($_GET["id"])) {
    echo "ID no encontrado.";
    exit;
}

$id = $_GET["id"];

$stmt = $conn->prepare("
    SELECT f.numero_recibo, f.fecha, f.comentario, f.total, c.nombre 
    FROM facturas f
    JOIN clientes c ON f.cliente_id = c.id
    WHERE f.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$factura = $resultado->fetch_assoc();

$detalle = $conn->query("
    SELECT nombre_articulo, cantidad, precio, total 
    FROM detalle_factura 
    WHERE factura_id = $id
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo <?php echo $factura["numero_recibo"]; ?></title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .recibo {
            width: 350px;
            margin: 0 auto;
            padding: 15px;
            background: white;
        }

        .recibo h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .recibo table {
            width: 100%;
            border-collapse: collapse;
        }

        .recibo th, .recibo td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        .recibo .total {
            font-weight: bold;
        }

        .acciones {
            text-align: center;
            margin-top: 20px;
        }

        .acciones a {
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <div class="recibo">
        <h2>Recibo - La Rubia</h2>
        <p><strong>Fecha:</strong> <?php echo $factura["fecha"]; ?></p>
        <p><strong>Cliente:</strong> <?php echo $factura["nombre"]; ?></p>
        <p><strong>Recibo #:</strong> <?php echo $factura["numero_recibo"]; ?></p>
        <table>
            <tr>
                <th>Artículo</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Total</th>
            </tr>
            <?php while ($fila = $detalle->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $fila["nombre_articulo"]; ?></td>
                <td><?php echo $fila["cantidad"]; ?></td>
                <td><?php echo $fila["precio"]; ?></td>
                <td><?php echo $fila["total"]; ?></td>
            </tr>
            <?php } ?>
        </table>
        <p class="total">Total a pagar: RD$ <?php echo number_format($factura["total"], 2); ?></p>
        <p><strong>Comentario:</strong> <?php echo $factura["comentario"]; ?></p>
    </div>

    <div class="acciones">
        <button onclick="window.print()" class="btn btn-verde">Imprimir</button>
        <a href="dashboard.php" class="btn btn-accion">Volver</a>
    </div>
</body>
</html>

