<?php
// POI_2026/ajax_crear_chat.php

session_start();
// Le decimos al navegador: "Lo que te voy a devolver es código puro, no una página web"
header('Content-Type: application/json');

// Recibimos el "paquete" de datos sigiloso (el JSON que manda Fetch)
$datos = json_decode(file_get_contents('php://input'), true);

if (isset($datos['id_usuario_receptor']) && isset($_SESSION['id_usuario'])) {
    
    require_once 'Controllers/ChatController.php';
    $controller = new ChatController();
    
    // Llamamos a la nueva función
    $id_chat = $controller->crearPrivadoAjax($datos['id_usuario_receptor']);
    
    if ($id_chat) {
        // Respuesta de éxito con el número de chat
        echo json_encode(['success' => true, 'id_chat' => $id_chat]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No se pudo crear en la BD']);
    }

} else {
    echo json_encode(['success' => false, 'error' => 'Faltan datos o sesión expirada']);
}
?>