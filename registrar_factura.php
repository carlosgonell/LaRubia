 <?php
include 'includes/auth.php';
include 'includes/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_cliente = $_POST["codigo_cliente"];
    $nombre_cliente = $_POST["nombre_cliente"];
    $comentario = $_POST["comentario"];
    $fecha = date('Y-m-d');

    $stmt = $conn->prepare("SELECT id FROM clientes WHERE codigo = ?");
    $stmt->bind_param("s", $codigo_cliente);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO clientes (codigo, nombre) VALUES (?, ?)");
        $stmt->bind_param("ss", $codigo_cliente, $nombre_cliente);
        $stmt->execute();
        $cliente_id = $stmt->insert_id;
    } else {
        $fila = $resultado->fetch_assoc();
        $cliente_id = $fila['id'];
    }

    $numero_recibo = "REC-" . str_pad(rand(1, 999), 3, "0", STR_PAD_LEFT);
    $total_general = 0;

    $stmt = $conn->prepare("INSERT INTO facturas (numero_recibo, fecha, cliente_id, comentario, total) VALUES (?, ?, ?, ?, 0)");
    $stmt->bind_param("ssis", $numero_recibo, $fecha, $cliente_id, $comentario);
    $stmt->execute();
    $factura_id = $stmt->insert_id;

    foreach ($_POST["articulos"] as $item) {
        $nombre = $item["nombre"];
        $cantidad = (int)$item["cantidad"];
        $precio = (float)$item["precio"];
        $total = $cantidad * $precio;
        $total_general += $total;

        $stmt = $conn->prepare("INSERT INTO detalle_factura (factura_id, nombre_articulo, cantidad, precio, total) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isidd", $factura_id, $nombre, $cantidad, $precio, $total);
        $stmt->execute();
    }

    $stmt = $conn->prepare("UPDATE facturas SET total = ? WHERE id = ?");
    $stmt->bind_param("di", $total_general, $factura_id);
    $stmt->execute();

    header("Location: imprimir_recibo.php?id=" . $factura_id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Factura - La Rubia</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>Registrar Factura</h1>
        <form method="POST">
            <label>Código Cliente:</label>
            <input type="text" name="codigo_cliente" required>

            <label>Nombre Cliente:</label>
            <input type="text" name="nombre_cliente" required>

            <label>Comentario:</label>
            <input type="text" name="comentario">

            <h3>Artículos:</h3>
            <div id="articulos">
                <div class="item">
                    <input type="text" name="articulos[0][nombre]" placeholder="Nombre" required>
                    <input type="number" name="articulos[0][cantidad]" placeholder="Cantidad" required>
                    <input type="number" name="articulos[0][precio]" placeholder="Precio" required step="0.01">
                </div>
            </div>
            <button type="button" onclick="agregarArticulo()">+ Añadir otro artículo</button>

            <br><br>
            <button type="submit">Guardar e Imprimir</button>
            <a href="dashboard.php">Cancelar</a>
        </form>
    </div>

    <script>
        let index = 1;
        function agregarArticulo() {
            const container = document.getElementById("articulos");
            const html = `
            <div class="item">
                <input type="text" name="articulos[${index}][nombre]" placeholder="Nombre" required>
                <input type="number" name="articulos[${index}][cantidad]" placeholder="Cantidad" required>
                <input type="number" name="articulos[${index}][precio]" placeholder="Precio" required step="0.01">
            </div>`;
            container.insertAdjacentHTML("beforeend", html);
            index++;
        }
    </script>
</body>
</html>
