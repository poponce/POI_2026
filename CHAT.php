<?php
// POI_2026/CHAT.php

// 1. Verificamos Seguridad
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: Login.html");
    exit();
}

// 2. Traemos al Controlador para pedir la lista de chats
require_once 'Controllers/ChatController.php';
$controller = new ChatController();

$datos = $controller->index();
$misChats = $datos['misChats'];
$contactos = $datos['contactos'];

// 3. Pegamos toda la parte visual (La Vista)
// Como ya pedimos $misChats arriba, la vista de abajo ya los podrá usar
require_once 'Views/chat_vista.php';
?>