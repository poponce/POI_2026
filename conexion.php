<?php  
$servidor = "localhost";
$usuario ="root";
$contrasena ="admin";
$base_datos="POI_2026";

$conn = new mysqli($servidor, $usuario, $contrasena, $base_datos);

//verificar 
if($conn->connect_error){
    die("error de conexion: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>