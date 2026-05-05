<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: Login.html"); // O Login.php
    exit();
}
?>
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
<header class="bg-[#2e1d7f] text-white h-[80px] w-full fixed top-0 left-0 flex justify-between items-center px-8 shadow-md z-50">
    
    <div class="flex items-center">
        <img src="Recursos/Logo2.png" 
             alt="Logo" 
             class="h-[90px] w-auto object-contain relative z-10 transition-transform hover:scale-105">
    </div>

    <nav>
        <ul class="flex items-center gap-8">
            <li><a href="Home.php" class="hover:text-green-400 transition-colors"><i class="fas fa-home text-2xl"></i></a></li>
            <li><a href="CHAT.php" class="hover:text-green-400 transition-colors"><i class="fas fa-comments text-2xl"></i></a></li>
            <li><a href="Perfil.php" class="hover:text-green-400 transition-colors"><i class="fas fa-user text-2xl"></i></a></li>
            <li><a href="Ranking.php" class="hover:text-green-400 transition-colors"><i class="fas fa-trophy text-2xl"></i></a></li>
            <li><a href="Logout.php" class="hover:text-red-400 transition-colors"><i class="fas fa-sign-out-alt text-2xl"></i></a></li>
        </ul>
    </nav>

</header>

<div class="h-[80px]"></div>
    <div class="flex-1 flex overflow-hidden relative">
        
        <aside class="hidden md:flex flex-col bg-indigo-800 text-white md:w-1/6 lg:w-1/6 border-r border-purple-800">
            <div class="p-4 bg-indigo-950">
                <h2 class="font-bold">Chats Individuales</h2>
            </div>
            <div class="flex-1 overflow-y-auto p-2">
                <button class="w-full h-10 rounded-full border-2 mb-2 border-indigo-600
                hover:bg-green-950 transition: duration-700 ">
                    Estamos perdidas
                </button>
                <button class="w-full h-10 rounded-full border-2 mb-2 border-indigo-600
                hover:bg-green-950 transition: duration-700 ">
                    pelusa caligari
                </button>
                <button class="w-full h-10 rounded-full border-2 mb-2 border-indigo-600
                hover:bg-green-950 transition: duration-700 ">
                    el cacahuatazo
                </button>
            </div>
            <div class="p-4 bg-indigo-950">
                <h2 class="font-bold">Chats Grupales</h2>
            </div>
            <div class="flex-1 overflow-y-auto p-2">
                <button class="w-full h-10 rounded-full border-2 mb-2 border-indigo-600
                hover:bg-green-950 transition: duration-700 ">
                    werever
                </button>
                <button class="w-full h-10 rounded-full border-2 mb-2 border-indigo-600
                hover:bg-green-950 transition: duration-700 ">
                    werever
                </button>
            </div>
            
        </aside>
<!--                area de chat                -->
        <main class="flex-1 bg-gray-100 flex flex-col relative">
            <div class="bg-white p-3 border-b flex justify-between items-center shadow-sm">
                <div>
                    <h2 class="font-bold text-gray-800">pelusa caligari</h2>
                    <span class="text-xs text-green-500 flex items-center gap-1">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div> En línea
                    </span>
                </div>
                <i class="fa-solid fa-video text-gray-500 hover:text-blue-500 cursor-pointer"></i>
            </div>
<!--                 area de mensajes               -->
            <div id="cajaMensajes" class="flex-1 overflow-y-auto p-4 space-y-4">
                
            </div>
            <!--                  zona de envío de mensaje                 -->
            <div class="p-3 bg-white border-t flex gap-2">
                <label class="bg-green-600 cursor-pointer text-white w-10 h-10 rounded-full flex justify-center items-center hover:bg-green-800">
                    <input type="file" class="hidden " multiple>
                   <i class="fa-solid fa-file"></i>
                </label> 
                <button class="bg-green-600 text-white w-10 h-10 rounded-full item-center justify-center hover:bg-green-800">
                    <i class="fa-solid fa-map-location"></i>
                </button>
                </button>
                <input type="text" id="inputMensaje" placeholder="Escribe un mensaje..." class="flex-1 border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                <button id="btnEnviar" class="bg-green-700 text-white w-10 h-10 rounded-full flex items-center justify-center hover:bg-green-800">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </div>
        </main>
<!--                fin area del chat               -->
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

            <div class="bg-green-800/30 p-3 rounded border border-green-800 flex items-start gap-3 opacity-70">
                <input type="checkbox" checked class="mt-1 w-4 h-4 accent-yellow-400 cursor-pointer">
                <div class="flex-1">
                    <p class="text-sm font-medium leading-tight line-through text-green-400">Investigar precios de boletos</p>
                    <span class="text-[10px] text-green-500">Completada por: Ana</span>
                </div>
            </div>

        </div>
    </div>
</aside>
        
    </div>

    <footer class="bg-gray-800 text-gray-400 text-sm p-2 text-center">
        <p>&copy; 2026 FIFA World Cup App - Políticas de Privacidad</p>
    </footer>

    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>

<script>
    const miNombreUsuario = <?php echo json_encode($_SESSION['nombre_usuario'] ?? 'Error_Nombre'); ?>;
    const miIdUsuario = <?php echo json_encode($_SESSION['id_usuario'] ?? 0); ?>;
    
    const socket = io('http://172.20.10.2:3000');
    const inputMensaje = document.getElementById('inputMensaje');
    const btnEnviar = document.getElementById('btnEnviar');
    const cajaMensajes = document.getElementById('cajaMensajes');

    // Función para pintar mensajes
    function agregarBurbuja(datos) {
        const div = document.createElement('div');
        
        // Ahora comparamos por ID,
        const esMio = (datos.id_usuario === miIdUsuario);
        
        div.className = esMio ? "flex w-full items-end gap-2 justify-end" : "flex w-full items-end gap-2 justify-start";
        
        // ponemos datos.usuario
        div.innerHTML = `
            <div class="flex flex-col items-${esMio ? 'end' : 'start'}">
                <span class="text-xs text-indigo-900 font-bold mb-1 ml-1">${datos.usuario}</span>
                <span class="${esMio ? 'bg-green-200' : 'bg-white'} p-3 rounded-lg shadow max-w-xs text-sm">${datos.texto}</span>
            </div>
        `;
        
        cajaMensajes.appendChild(div);
        cajaMensajes.scrollTop = cajaMensajes.scrollHeight; // Bajarscroll automáticamente
    }

    // 1. Recibir todos los mensajes viejos al entrar
    socket.on('historial_mensajes', (mensajes_viejos) => {
        cajaMensajes.innerHTML = ''; // Limpiamos la caja
        mensajes_viejos.forEach(mensaje => {
            agregarBurbuja(mensaje); // Pintamos uno por uno
        });
    });

    // 2. Recibir un mensaje nuevo en tiempo real
    socket.on('mensaje_nuevo', (datos) => {
        agregarBurbuja(datos);
    });

    // 3. Enviar un mensaje
    btnEnviar.addEventListener('click', () => {
        const texto = inputMensaje.value.trim();
        if (texto !== '') {
            socket.emit('mensaje_nuevo', {
                id_usuario: miIdUsuario,
                usuario: miNombreUsuario,
                texto: texto
            });
            inputMensaje.value = '';
        }
    });

    // Enviar también al presionar la tecla "Enter"
    inputMensaje.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            btnEnviar.click();
        }
    });
</script>

</body>
</html>