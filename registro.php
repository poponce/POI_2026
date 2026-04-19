<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    //datos del formulario
    $nombre = $_POST['nombreCompleto'];
    $username = $_POST['username'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $password_encriptada = password_hash($password, PASSWORD_DEFAULT); // encriptación

    $sql = "INSERT INTO Usuario (Nombre_Completo, Nombre_Usuario, Correo, Contrasena) VALUES (?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("ssss",$nombre, $username, $correo, $password_encriptada);

    if($stmt->execute()){
        header("Location: Login.html");
        exit();
    } else{
        echo "Error al registrarse: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>