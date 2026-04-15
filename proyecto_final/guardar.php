<?php
// Configuración apuntando al contenedor de Docker
$servidor = "db"; 
$usuario_db = "root"; 
$password_db = "root"; 
$nombre_db = "mi_proyecto";

$conexion = new mysqli($servidor, $usuario_db, $password_db, $nombre_db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    
    $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, contrasena) VALUES ('$usuario', '$contrasena_encriptada')";

    if ($conexion->query($sql) === TRUE) {
        echo "<h2 style='color: green; text-align: center;'>¡Éxito! Datos guardados en la base de datos de Docker.</h2>";
        echo "<div style='text-align: center;'><a href='index.html'>Volver al inicio</a></div>";
    } else {
        echo "Error: " . $sql . "<br>" . $conexion->error;
    }
}

$conexion->close();
?>