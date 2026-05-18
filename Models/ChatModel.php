<?php
// Models/ChatModel.php

class ChatModel {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    public function obtenerChatsDeUsuario($id_usuario) {
        $chats = [];
        $sql = "CALL sp_ObtenerChatsUsuario(?)";
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $id_usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            while ($fila = $resultado->fetch_assoc()) {
                $chats[] = $fila;
            }
            $stmt->close();
            $this->conn->next_result(); 
        }
        return $chats;
    }

    // Obtener todos los usuarios excepto yo mismo
    public function obtenerUsuariosDisponibles($mi_id) {
        $usuarios = [];
        $sql = "SELECT ID_Usuario, Nombre_Usuario FROM Usuario WHERE ID_Usuario != ?";
        
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("i", $mi_id);
            $stmt->execute();
            $resultado = $stmt->get_result();
            
            while ($fila = $resultado->fetch_assoc()) {
                $usuarios[] = $fila;
            }
            $stmt->close();
        }
        return $usuarios;
    }

    // Crear o recuperar chat privado
    public function crearChatPrivado($id_usuario1, $id_usuario2) {
        $sql = "CALL sp_CrearChatPrivado(?, ?)";
        if ($stmt = $this->conn->prepare($sql)) {
            $stmt->bind_param("ii", $id_usuario1, $id_usuario2);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($fila = $resultado->fetch_assoc()) {
                $id_chat = $fila['ID_Chat'];
            }
            $stmt->close();
            $this->conn->next_result(); // Limpiamos el procedure
            return $id_chat ?? null;
        }
        return null;
    }


// Crear un chat grupal
    public function crearChatGrupal($id_creador, $nombre_grupo, $ids_participantes) {
        try {
            // Iniciamos la transacción de seguridad
            $this->conn->begin_transaction();

            // 1. Creamos el chat principal
            $sqlChat = "INSERT INTO Chat (Tipo, Nombre_Grupo) VALUES ('Grupal', ?)";
            $stmt = $this->conn->prepare($sqlChat);
            $stmt->bind_param("s", $nombre_grupo);
            $stmt->execute();
            $id_chat = $this->conn->insert_id; // Obtenemos el ID nuevecito

            // 2. Metemos al creador con su rol
            $sqlCreador = "INSERT INTO Participantes_Chat (ID_Chat, ID_Usuario, Rol) VALUES (?, ?, 'Creador')";
            $stmtC = $this->conn->prepare($sqlCreador);
            $stmtC->bind_param("ii", $id_chat, $id_creador);
            $stmtC->execute();

            // 3. Metemos al resto de los invitados
            $sqlMiembro = "INSERT INTO Participantes_Chat (ID_Chat, ID_Usuario, Rol) VALUES (?, ?, 'Miembro')";
            $stmtM = $this->conn->prepare($sqlMiembro);
            
            foreach ($ids_participantes as $id_invitado) {
                $stmtM->bind_param("ii", $id_chat, $id_invitado);
                $stmtM->execute();
            }

            // Si todo salió perfecto, guardamos los cambios reales en MySQL
            $this->conn->commit();
            return $id_chat;

        } catch (Exception $e) {
            // Si hubo un error, cancelamos todo
            $this->conn->rollback();
            return false;
        }
    }

}
?>