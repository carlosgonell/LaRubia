 <?php
$host = "localhost";
$usuario = "root";
$clave = "060305"; // Cambia esto si tu MySQL tiene contraseña
$bd = "la_rubia";

$conn = new mysqli($host, $usuario, $clave, $bd);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>

