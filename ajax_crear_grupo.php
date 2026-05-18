<?php
// POI_2026/ajax_crear_grupo.php

session_start();
header('Content-Type: application/json');

$datos = json_decode(file_get_contents('php://input'), true);

if (isset($datos['nombre_grupo']) && isset($datos['participantes']) && isset($_SESSION['id_usuario'])) {
    
    require_once 'Controllers/ChatController.php';
    $controller = new ChatController();
    
    $id_chat = $controller->crearGrupalAjax($datos['nombre_grupo'], $datos['participantes']);
    
    if ($id_chat) {
        echo json_encode(['success' => true, 'id_chat' => $id_chat]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error al crear el grupo']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
}
?>