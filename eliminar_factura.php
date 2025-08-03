 <?php
include 'includes/auth.php';
include 'includes/conexion.php';

if (!isset($_GET["id"])) {
    header("Location: ver_facturas.php");
    exit;
}

$id = $_GET["id"];

$conn->query("DELETE FROM detalle_factura WHERE factura_id = $id");
$conn->query("DELETE FROM facturas WHERE id = $id");

header("Location: ver_facturas.php");
exit;
