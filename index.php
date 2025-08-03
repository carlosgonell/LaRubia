<?php
session_start();
include 'includes/conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $clave = hash("sha256", $_POST["clave"]);

    $sql = "SELECT * FROM usuarios WHERE usuario = ? AND clave = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $usuario, $clave);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $_SESSION["usuario"] = $usuario;
        header("Location: dashboard.php");
        exit;
    } else {
        $mensaje = "Usuario o clave incorrecta.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - La Rubia</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="login-container">
        <h1>La Rubia</h1>
        <form method="POST" action="">
            <label>Usuario:</label>
            <input type="text" name="usuario" required>
            <label>Contraseña:</label>
            <input type="password" name="clave" required>
            <button type="submit">Ingresar</button>
        </form>
        <p class="mensaje-error"><?php echo $mensaje; ?></p>
    </div>
</body>
</html>
