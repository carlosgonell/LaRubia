 
<?php
include 'includes/auth.php';
include 'includes/conexion.php';

if (!isset($_GET["id"])) {
    header("Location: ver_facturas.php");
    exit;
}

$id = $_GET["id"];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comentario = $_POST["comentario"];
    $stmt = $conn->prepare("UPDATE facturas SET comentario = ? WHERE id = ?");
    $stmt->bind_param("si", $comentario, $id);
    $stmt->execute();
    $mensaje = "Factura actualizada correctamente.";
}

$stmt = $conn->prepare("SELECT comentario FROM facturas WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$factura = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Factura</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>Editar Comentario</h1>
        <form method="POST">
            <label>Comentario:</label>
            <input type="text" name="comentario" value="<?php echo htmlspecialchars($factura["comentario"]); ?>">
            <button type="submit" class="btn btn-verde">Guardar</button>
        </form>
        <br>
        <a href="ver_facturas.php" class="btn btn-accion">Volver</a>
        <p><?php echo $mensaje; ?></p>
    </div>
</body>
</html>
