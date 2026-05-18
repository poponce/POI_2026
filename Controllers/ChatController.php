<?php
// Controllers/ChatController.php

require_once 'Config/Database.php';
require_once 'Models/ChatModel.php';

class ChatController {
    private $model;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->model = new ChatModel($this->db);
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: Login.html");
            exit();
        }

        $id_usuario = $_SESSION['id_usuario'];
        
        $listaChats = $this->model->obtenerChatsDeUsuario($id_usuario);
        // NUEVO: Pedimos la lista de contactos
        $contactos = $this->model->obtenerUsuariosDisponibles($id_usuario);

        // Devolvemos ambos en un arreglo
        return [
            'misChats' => $listaChats,
            'contactos' => $contactos
        ];
    }

    // Función que se dispara al darle al botón "Chatear"
    public function crearPrivado($id_receptor) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_remitente = $_SESSION['id_usuario'];
        
        $this->model->crearChatPrivado($id_remitente, $id_receptor);
        
        // Recargamos la página para que aparezca en la barra izquierda
        header("Location: CHAT.php");
        exit();
    }

// Función exclusiva para llamadas silenciosas (AJAX)
    public function crearPrivadoAjax($id_receptor) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_remitente = $_SESSION['id_usuario'];
        
        // El modelo hace el trabajo y nos devuelve el ID del chat
        $id_chat = $this->model->crearChatPrivado($id_remitente, $id_receptor);
        
        return $id_chat;
    }

    public function crearGrupalAjax($nombre_grupo, $participantes) {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $id_creador = $_SESSION['id_usuario'];
        
        return $this->model->crearChatGrupal($id_creador, $nombre_grupo, $participantes);
    }


}
?>