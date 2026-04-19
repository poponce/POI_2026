<?php
session_start();
require 'conexion.php';

if (isset($_SESSION['id_usuario'])){
    $id = $_SESSION['id_usuario'];
    $sql = "UPDATE Usuario SET Estado_Conexion = FALSE WHERE ID_Usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

session_unset();
session_destroy();

header("Location: Login.html");
exit();
?>