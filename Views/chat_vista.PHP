<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Chat Mundial 2026</title>
</head>
<body class="bg-gray-200 font-medium h-screen flex flex-col overflow-hidden">

    <?php include 'Components/header.php'; ?>
    <div class="h-[80px]"></div> <div class="flex-1 flex overflow-hidden relative">
        
        <aside class="hidden md:flex flex-col bg-indigo-800 text-white md:w-1/6 lg:w-1/6 border-r border-purple-800">
            <div class="p-4 bg-indigo-950 flex justify-between items-center">
                <h2 class="font-bold">Mis Chats</h2>
                <div class="flex gap-2">
                    <button title="Nuevo Privado" onclick="abrirModalPrivado()" class="text-xs p-1 bg-indigo-700 rounded hover:bg-indigo-600">👤+</button>
                    <button title="Nuevo Grupo" onclick="abrirModalGrupal()" class="text-xs p-1 bg-green-700 rounded hover:bg-green-600">👥+</button>
                </div>
            </div>

            <div id="contenedorChats" class="flex-1 overflow-y-auto p-2">
                <?php if (empty($misChats)): ?>
                    <p id="mensajeVacio" class="text-sm text-indigo-300 text-center mt-4">Aún no tienes chats.</p>
...
                <?php else: ?>
                    <?php foreach ($misChats as $chat): ?>
                        <button class="w-full h-12 rounded-full border-2 mb-2 border-indigo-600 hover:bg-green-950 transition duration-700 flex items-center justify-between px-3" 
                                onclick="cargarChat(<?php echo $chat['ID_Chat']; ?>, '<?php echo $chat['Nombre_Mostrar']; ?>', '<?php echo $chat['Tipo']; ?>')">
                            
                            <span class="truncate w-3/4 text-left text-sm"><?php echo htmlspecialchars($chat['Nombre_Mostrar']); ?></span>
                            
                            <?php if ($chat['Tipo'] === 'Privado'): ?>
    <span id="bolita_<?php echo $chat['ID_Chat']; ?>" 
          class="w-3 h-3 rounded-full transition-colors duration-300 <?php echo $chat['Estado_Conexion'] ? 'bg-green-500 shadow-[0_0_5px_#22c55e]' : 'bg-gray-300'; ?>">
    </span>
<?php endif; ?>
                            
                        </button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>

        <main class="flex-1 bg-gray-100 flex flex-col relative">
            
            <div class="bg-white p-3 border-b flex justify-between items-center shadow-sm">
                <div>
                    <h2 id="nombreChatActivo" class="font-bold text-gray-800">Selecciona un chat</h2>
                    <span id="estadoChatActivo" class="text-xs text-green-500 flex items-center gap-1 hidden">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div> En línea
                    </span>
                </div>
                <button id="btnIniciarLlamada" class="hidden text-gray-500 hover:text-blue-500 cursor-pointer transition-colors p-2 rounded-full hover:bg-gray-200">
                    <i class="fa-solid fa-video text-xl"></i>
                </button>
            </div>

            <div id="cajaMensajes" class="flex-1 overflow-y-auto p-4 space-y-4">
                </div>

            <div class="p-3 bg-white border-t flex gap-2">
                <label class="bg-green-600 cursor-pointer text-white w-10 h-10 rounded-full flex justify-center items-center hover:bg-green-800">
                    <input type="file" id="inputFile" class="hidden" accept="image/*, .pdf, .txt, .doc, .docx">
                    <i class="fa-solid fa-file"></i>
                </label> 
                <button id="btnUbicacion" class="bg-green-600 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-green-800 transition-colors">
                    <i class="fa-solid fa-map-location"></i>
                </button>
                <input type="text" id="inputMensaje" placeholder="Escribe un mensaje..." class="flex-1 border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                <button id="btnEnviar" class="bg-green-700 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-green-800">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </main>

        <aside class="hidden lg:flex flex-col bg-green-800 text-white w-1/4 border-l border-green-900 overflow-y-auto">
            <div class="p-4 border-b border-green-700 bg-green-900/50">
                <h2 class="font-bold text-yellow-400 mb-4"><i class="fa-solid fa-medal mr-2"></i>Mis Logros</h2>
                <div class="bg-green-800 p-3 rounded mb-3 border border-green-600 shadow-sm">
                    <div class="flex justify-between items-end mb-1">
                        <h3 class="font-bold text-xs text-white">Mensajes Diarios</h3>
                        <span class="text-xs text-green-300">5/10</span>
                    </div>
                    <div class="w-full bg-green-950 h-2 rounded-full">
                        <div class="bg-yellow-400 h-2 rounded-full transition-all duration-500" style="width: 50%"></div>
                    </div>
                </div>
            </div>

            <div class="p-4 flex-1">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-bold"><i class="fa-solid fa-list-check mr-2"></i>Tareas</h2>
                    <button class="bg-yellow-500 hover:bg-yellow-400 text-green-900 text-xs font-bold py-1 px-2 rounded shadow transition-colors">
                        <i class="fa-solid fa-plus"></i> Nueva
                    </button>
                </div>
                <div class="space-y-3">
                    <div class="bg-green-700/50 p-3 rounded border border-green-600 flex items-start gap-3 hover:bg-green-700 transition-colors">
                        <input type="checkbox" class="mt-1 w-4 h-4 accent-yellow-400 cursor-pointer">
                        <div class="flex-1">
                            <p class="text-sm font-medium leading-tight">Traer las botanas para el partido</p>
                            <span class="text-[10px] text-green-300">Asignado a: Todos</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div id="modalPrivado" class="hidden fixed inset-0 bg-black/60 z-[100] flex justify-center items-center backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        
        <div class="flex justify-between items-center mb-6 border-b pb-3">
            <h2 class="text-xl font-bold text-indigo-900">Nuevo Chat Privado</h2>
            <button onclick="cerrarModalPrivado()" class="text-gray-400 hover:text-red-500 transition-colors">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="max-h-[60vh] overflow-y-auto space-y-2 pr-2">
            <?php if(empty($contactos)): ?>
                <p class="text-center text-gray-500 py-4">No hay más usuarios registrados.</p>
            <?php else: ?>
                <?php foreach($contactos as $contacto): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg hover:bg-indigo-50 border border-transparent hover:border-indigo-100 transition-colors">
                        
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-200 text-indigo-700 flex items-center justify-center font-bold">
                                <?php echo substr($contacto['Nombre_Usuario'], 0, 1); ?>
                            </div>
                            <span class="font-semibold text-gray-700"><?php echo htmlspecialchars($contacto['Nombre_Usuario']); ?></span>
                        </div>

                        <button onclick="iniciarChatPrivado(<?php echo $contacto['ID_Usuario']; ?>, '<?php echo htmlspecialchars($contacto['Nombre_Usuario']); ?>')" 
                            class="bg-indigo-600 text-white px-4 py-2 rounded-full hover:bg-indigo-800 text-sm font-bold shadow transition-colors">
                            Chatear
                        </button>
                        
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<div id="modalGrupal" class="hidden fixed inset-0 bg-black/60 z-[100] flex justify-center items-center backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-2xl p-6 w-full max-w-md mx-4">
        
        <div class="flex justify-between items-center mb-4 border-b pb-3">
            <h2 class="text-xl font-bold text-green-700">Crear Nuevo Grupo</h2>
            <button onclick="cerrarModalGrupal()" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-bold text-gray-700 mb-1">Nombre del Grupo:</label>
            <input type="text" id="inputNombreGrupo" placeholder="Ej. Los de POI" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <label class="block text-sm font-bold text-gray-700 mb-2">Selecciona a los integrantes:</label>
        <div class="max-h-[40vh] overflow-y-auto space-y-2 pr-2 mb-4 border rounded p-2">
            <?php if(empty($contactos)): ?>
                <p class="text-center text-gray-500 text-sm">No hay usuarios disponibles.</p>
            <?php else: ?>
                <?php foreach($contactos as $contacto): ?>
                    <label class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded cursor-pointer border border-transparent hover:border-green-100">
                        <input type="checkbox" value="<?php echo $contacto['ID_Usuario']; ?>" class="checkbox-integrante w-4 h-4 text-green-600 accent-green-600">
                        <span class="font-medium text-gray-700"><?php echo htmlspecialchars($contacto['Nombre_Usuario']); ?></span>
                    </label>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <button onclick="guardarGrupo()" class="w-full bg-green-600 text-white px-4 py-2 rounded-full hover:bg-green-800 font-bold shadow transition-colors">
            Crear Grupo
        </button>
    </div>
</div>
</div> 
    
<div id="modalVideollamada" class="hidden fixed inset-0 bg-gray-900 z-[200] flex flex-col justify-center items-center backdrop-blur-md">
    
    <div id="estadoLlamada" class="absolute top-10 text-white text-xl font-bold z-10 bg-black/60 px-8 py-3 rounded-full shadow-lg">
        Llamando...
    </div>

    <video id="videoRemoto" class="w-full h-full object-cover" autoplay playsinline></video>

    <div class="absolute bottom-32 right-8 w-32 md:w-48 bg-black rounded-xl overflow-hidden border-2 border-gray-600 shadow-2xl">
        <video id="videoLocal" class="w-full h-auto object-cover" autoplay playsinline muted></video>
    </div>

    <div class="absolute bottom-10 flex gap-8 z-10">
        <button id="btnContestarLlamada" class="hidden bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center hover:bg-green-600 transition shadow-[0_0_15px_#22c55e]">
            <i class="fa-solid fa-phone text-2xl"></i>
        </button>
        
        <button id="btnColgarLlamada" class="bg-red-500 text-white w-16 h-16 rounded-full flex items-center justify-center hover:bg-red-600 transition shadow-[0_0_15px_#ef4444]">
            <i class="fa-solid fa-phone-slash text-2xl"></i>
        </button>
    </div>
</div>

    <footer class="bg-gray-800 text-gray-400 text-sm p-2 text-center">
        <p>&copy; 2026 FIFA World Cup App - Políticas de Privacidad</p>
    </footer>

    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script> <script>
        const miNombreUsuario = <?php echo json_encode($_SESSION['nombre_usuario'] ?? 'Error_Nombre'); ?>;
        const miIdUsuario = <?php echo json_encode($_SESSION['id_usuario'] ?? 0); ?>;
    </script>

    <script src="js/chat.js"></script>
</body>
</html>