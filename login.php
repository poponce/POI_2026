<?php
session_start(); //iniciamos sesion del usuario
require 'conexion.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["nombreUsuario"];
    $password_ingresada = $_POST["password"];

    //buscar si existe el usuario
    $sql = "SELECT ID_Usuario, Nombre_Usuario, Contrasena FROM Usuario WHERE Nombre_Usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows >0) {
    $usuario = $resultado->fetch_assoc();

        if(password_verify($password_ingresada, $usuario['Contrasena'])){
            $_SESSION['id_usuario'] = $usuario['ID_Usuario'];
            $_SESSION['nombre_Usuario'] = $usuario['Nombre_Usuario'];

            $update_sql = "UPDATE Usuario SET Estado_Conexion = TRUE WHERE ID_Usuario = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $usuario["ID_Usuario"]);
            $update_stmt->execute();
            
            header("location: Home.php");
            exit();
        }else{
            echo "Contraseña incorrecta.";
        }
    }else{
        echo "no se encontró ningún usuario con ese nombre.";
    }

    $stmt->close();
    $conn->close();
}
?>