<?php
// POI_2026/api_subir_archivo.php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['id_usuario'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

// Verificamos si llegó un archivo de forma sigilosamente
if (isset($_FILES['archivo'])) {
    $archivo = $_FILES['archivo'];
    $nombreOriginal = $archivo['name'];
    $tmpPath = $archivo['tmp_name'];
    $error = $archivo['error'];

    if ($error === 0) {
        // Obtenemos la extensión (ej. png, pdf) y creamos un nombre único
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        $nombreUnico = uniqid('file_') . '.' . $extension;
        $destino = 'uploads/' . $nombreUnico;

        // Definimos si es una imagen o un archivo general
        $extensionesImagen = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $tipo = in_array($extension, $extensionesImagen) ? 'Imagen' : 'Archivo';

        // Movemos el archivo a la carpeta 'uploads'
        if (move_uploaded_file($tmpPath, $destino)) {
            echo json_encode([
                'success' => true,
                'url' => $destino, // La ruta que usaremos en el chat (ej. uploads/file_123.png)
                'tipo' => $tipo
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al guardar en el servidor']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Error en la subida. Código: ' . $error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No se recibió ningún archivo']);
}
?>