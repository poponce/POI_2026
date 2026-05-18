// js/chat.js

// 1. CONEXIÓN A NODE (Asegúrate de que sea la IP o localhost que estés usando)
const socket = io('http://localhost:3000'); //localhost - 172.20.10.2

// Encendemos mi buscapersonas personal apenas entro a la página
socket.emit('conectar_buscapersonas', miIdUsuario);

// Cuando Node me avise que ALGUIEN MÁS creó un chat conmigo
socket.on('te_crearon_un_chat', (datos) => {
    // Lo dibujo usando el nombre de la persona que me lo mandó
    dibujarChatEnBarra(datos.id_chat, datos.nombre_remitente, datos.tipo_chat);
});

// ================= ESTADOS DE CONEXIÓN EN TIEMPO REAL =================

socket.on('amigo_se_conecto', (chatsAfectados) => {
    chatsAfectados.forEach(id_chat => {
        const bolita = document.getElementById(`bolita_${id_chat}`);
        if (bolita) {
            bolita.classList.remove('bg-gray-300');
            bolita.classList.add('bg-green-500', 'shadow-[0_0_5px_#22c55e]'); // Verde 500
        }
        if (chatActivoId === id_chat) {
            document.getElementById('estadoChatActivo').classList.remove('hidden');
        }
    });
});

socket.on('amigo_se_desconecto', (chatsAfectados) => {
    chatsAfectados.forEach(id_chat => {
        const bolita = document.getElementById(`bolita_${id_chat}`);
        if (bolita) {
            bolita.classList.remove('bg-green-500', 'shadow-[0_0_5px_#22c55e]');
            bolita.classList.add('bg-gray-300'); // Gris
        }
        if (chatActivoId === id_chat) {
            document.getElementById('estadoChatActivo').classList.add('hidden');
        }
    });
});

const inputMensaje = document.getElementById('inputMensaje');
const btnEnviar = document.getElementById('btnEnviar');
const cajaMensajes = document.getElementById('cajaMensajes');

let chatActivoId = null; 

// ================= LÓGICA DE INTERFAZ Y CHATS =================

function cargarChat(idChat, nombreMostrar, tipoChat) {
    chatActivoId = idChat;
    
    document.getElementById('nombreChatActivo').innerText = nombreMostrar;
    const estadoSpan = document.getElementById('estadoChatActivo');
    const btnLlamada = document.getElementById('btnIniciarLlamada'); // Agarramos el botón
    
    if (tipoChat === 'Privado') {
        btnLlamada.classList.remove('hidden'); // Lo mostramos
        
        const bolita = document.getElementById(`bolita_${idChat}`);
        if (bolita && !bolita.classList.contains('bg-gray-300')) {
            estadoSpan.classList.remove('hidden');
        } else {
            estadoSpan.classList.add('hidden'); 
        }
    } else {
        btnLlamada.classList.add('hidden'); // Lo ocultamos en grupos
        estadoSpan.classList.add('hidden');
    }

    socket.emit('entrar_chat', idChat);
}

function agregarBurbuja(datos) {
    const div = document.createElement('div');
    const esMio = (datos.id_usuario === miIdUsuario);
    
    div.className = esMio ? "flex w-full items-end gap-2 justify-end" : "flex w-full items-end gap-2 justify-start";
    
    let contenidoImpreso = '';
    
    // SI ES UBICACIÓN
    if (datos.tipo === 'Ubicación') {
        contenidoImpreso = `
            <a href="${datos.texto}" target="_blank" class="flex items-center gap-2 bg-blue-100 text-blue-800 p-3 rounded-lg shadow max-w-xs text-sm hover:bg-blue-200 transition-colors">
                <i class="fa-solid fa-map-location-dot text-xl"></i> <span class="underline font-bold">Ubicación en Maps</span>
            </a>
        `;
    } 
    // SI ES IMAGEN
    else if (datos.tipo === 'Imagen') {
        contenidoImpreso = `
            <div class="${esMio ? 'bg-green-200' : 'bg-white'} p-2 rounded-lg shadow max-w-xs">
                <img src="${datos.texto}" alt="Imagen enviada" class="rounded-lg max-h-48 w-auto object-contain cursor-pointer hover:opacity-90" onclick="window.open('${datos.texto}', '_blank')">
            </div>
        `;
    } 
    // SI ES ARCHIVO (TXT, PDF, etc)
    else if (datos.tipo === 'Archivo') {
        contenidoImpreso = `
            <a href="${datos.texto}" download class="flex items-center gap-2 ${esMio ? 'bg-green-200' : 'bg-white'} p-3 rounded-lg shadow max-w-xs text-sm hover:opacity-80 transition-colors">
                <i class="fa-solid fa-file-arrow-down text-2xl text-indigo-600"></i>
                <span class="underline font-bold text-gray-700 truncate w-32">Descargar Archivo</span>
            </a>
        `;
    } 
    // SI ES TEXTO NORMAL
    else {
        contenidoImpreso = `<span class="${esMio ? 'bg-green-200' : 'bg-white'} p-3 rounded-lg shadow max-w-xs text-sm">${datos.texto}</span>`;
    }

    div.innerHTML = `
        <div class="flex flex-col items-${esMio ? 'end' : 'start'}">
            <span class="text-xs text-indigo-900 font-bold mb-1 ml-1">${datos.usuario}</span>
            ${contenidoImpreso}
        </div>
    `;
    
    cajaMensajes.appendChild(div);
    cajaMensajes.scrollTop = cajaMensajes.scrollHeight; 
}

// ================= SOCKET.IO (TIEMPO REAL) =================

socket.on('historial_mensajes', (mensajes_viejos) => {
    cajaMensajes.innerHTML = ''; 
    mensajes_viejos.forEach(mensaje => agregarBurbuja(mensaje));
});

socket.on('mensaje_nuevo', (datos) => {
    agregarBurbuja(datos);
});

// ================= ENVÍO DE MENSAJES =================

btnEnviar.addEventListener('click', () => {
    const texto = inputMensaje.value.trim();
    if (texto !== '' && chatActivoId !== null) {
        socket.emit('mensaje_nuevo', {
            id_usuario: miIdUsuario,
            usuario: miNombreUsuario,
            texto: texto,
            id_chat: chatActivoId
        });
        inputMensaje.value = '';
    } else if (chatActivoId === null) {
        alert("Por favor selecciona un chat de la lista izquierda primero.");
    }
});

// ================= ENVÍO DE UBICACIÓN =================
const btnUbicacion = document.getElementById('btnUbicacion');

btnUbicacion.addEventListener('click', () => {
    // Verificamos que esté dentro de un chat
    if (chatActivoId === null) return alert("Selecciona un chat primero.");

    // Verificamos que el navegador soporte la ubicación
    if (!navigator.geolocation) {
        return alert("Tu navegador no soporta la geolocalización.");
    }

    // Le cambiamos el ícono temporalmente para que parezca que está "cargando"
    btnUbicacion.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const lat = posicion.coords.latitude;
            const lng = posicion.coords.longitude;
            
            // Creamos el enlace oficial de Google Maps
            const enlaceMaps = `https://www.google.com/maps?q=${lat},${lng}`;

            // Se lo mandamos a Node.js con el tipo 'Ubicación'
            socket.emit('mensaje_nuevo', {
                id_usuario: miIdUsuario,
                usuario: miNombreUsuario,
                texto: enlaceMaps,
                id_chat: chatActivoId,
                tipo: 'Ubicación' // ESTO ES CLAVE PARA TU RÚBRICA
            });

            // Regresamos el botón a la normalidad
            btnUbicacion.innerHTML = '<i class="fa-solid fa-map-location"></i>';
        },
        (error) => {
            btnUbicacion.innerHTML = '<i class="fa-solid fa-map-location"></i>';
            alert("No se pudo obtener la ubicación. Asegúrate de darle permisos al navegador cuando te pregunte.");
        }
    );
});

inputMensaje.addEventListener('keypress', function (e) {
    if (e.key === 'Enter') btnEnviar.click();
});

// ================= MODAL Y AJAX (NUEVO CHAT) =================

function abrirModalPrivado() {
    document.getElementById('modalPrivado').classList.remove('hidden');
}

function cerrarModalPrivado() {
    document.getElementById('modalPrivado').classList.add('hidden');
}

async function iniciarChatPrivado(idReceptor, nombreReceptor) {
    try {
        const respuesta = await fetch('ajax_crear_chat.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id_usuario_receptor: idReceptor })
        });
        
        const datos = await respuesta.json();
        
        if (datos.success) {
            cerrarModalPrivado();
            
            // 1. ¡ME LO DIBUJO A MÍ MISMO AL INSTANTE!
            dibujarChatEnBarra(datos.id_chat, nombreReceptor, 'Privado');
            
            // 2. ¡LE AVISO A LA OTRA PERSONA!
            socket.emit('notificar_nuevo_chat', {
                id_receptor: idReceptor,
                id_chat: datos.id_chat,
                nombre_remitente: miNombreUsuario, // Mi nombre, para que el otro sepa quién soy
                tipo_chat: 'Privado'
            });
            
        } else {
            alert("Hubo un error: " + datos.error);
        }
    } catch (error) {
        console.error("Error de comunicación:", error);
    }
}

// Función para fabricar e inyectar el botón en la pantalla
function dibujarChatEnBarra(idChat, nombreMostrar, tipoChat) {
    const contenedor = document.getElementById('contenedorChats');
    const mensajeVacio = document.getElementById('mensajeVacio');
    
    // Si estaba el texto "Aún no tienes chats", lo borramos
    if (mensajeVacio) mensajeVacio.remove();

    // Fabricamos el botón
    const btn = document.createElement('button');
    btn.className = "w-full h-12 rounded-full border-2 mb-2 border-indigo-600 hover:bg-green-950 transition duration-700 flex items-center justify-between px-3";
    btn.onclick = () => cargarChat(idChat, nombreMostrar, tipoChat);
    
    let contenidoHtml = `<span class="truncate w-3/4 text-left text-sm">${nombreMostrar}</span>`;
    
    if (tipoChat === 'Privado') {
        // ¡Aquí estaba el error! Faltaba el id="bolita_${idChat}" y lo ajusté a tu verde 500
        contenidoHtml += `<span id="bolita_${idChat}" class="w-3 h-3 bg-green-500 shadow-[0_0_5px_#22c55e] rounded-full transition-colors duration-300"></span>`;
    }
    
    btn.innerHTML = contenidoHtml;
    
    // Lo pegamos hasta arriba de la lista
    contenedor.prepend(btn);
}

// ================= MODAL GRUPAL =================
function abrirModalGrupal() {
    document.getElementById('modalGrupal').classList.remove('hidden');
}

function cerrarModalGrupal() {
    document.getElementById('modalGrupal').classList.add('hidden');
    document.getElementById('inputNombreGrupo').value = ''; // Limpiamos el texto
}

async function guardarGrupo() {
    const nombreGrupo = document.getElementById('inputNombreGrupo').value.trim();
    
    // Recolectamos todos los checkboxes que el usuario marcó con palomita
    const checkboxesMarcados = document.querySelectorAll('.checkbox-integrante:checked');
    const idsSeleccionados = Array.from(checkboxesMarcados).map(cb => parseInt(cb.value));

    // Validaciones
    if (nombreGrupo === '') return alert("Debes ponerle un nombre al grupo.");
    if (idsSeleccionados.length < 2) return alert("Selecciona al menos 2 personas para el grupo.");

    try {
        const respuesta = await fetch('ajax_crear_grupo.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                nombre_grupo: nombreGrupo, 
                participantes: idsSeleccionados 
            })
        });
        
        const datos = await respuesta.json();
        
        if (datos.success) {
            cerrarModalGrupal();
            
            // 1. Me dibujo el grupo a mí mismo
            dibujarChatEnBarra(datos.id_chat, nombreGrupo, 'Grupal');
            
            // 2. Le avisamos a TODOS los participantes usando un ciclo
            idsSeleccionados.forEach(id_invitado => {
                socket.emit('notificar_nuevo_chat', {
                    id_receptor: id_invitado,
                    id_chat: datos.id_chat,
                    nombre_remitente: nombreGrupo, // Aquí mostramos el nombre del grupo en la barra
                    tipo_chat: 'Grupal'
                });
            });
            
        } else {
            alert("Error: " + datos.error);
        }
    } catch (error) {
        console.error("Error al crear grupo:", error);
    }
}

// ================= SUBIDA DE ARCHIVOS =================
const inputFile = document.getElementById('inputFile');

inputFile.addEventListener('change', async (e) => {
    const archivo = e.target.files[0];
    if (!archivo) return; // Si canceló la selección, no hacemos nada

    if (chatActivoId === null) {
        inputFile.value = ''; // Limpiamos la selección
        return alert("Selecciona un chat primero.");
    }

    // Usamos FormData para empaquetar el archivo como si fuera un formulario real
    const formData = new FormData();
    formData.append('archivo', archivo);

    try {
        // 1. Enviamos el archivo a nuestra API local
        const respuesta = await fetch('api_subir_archivo.php', {
            method: 'POST',
            body: formData
        });
        
        const datosApi = await respuesta.json();

        if (datosApi.success) {
            // 2. Si la API lo guardó bien, le avisamos a Socket.io para que lo ponga en el chat
            socket.emit('mensaje_nuevo', {
                id_usuario: miIdUsuario,
                usuario: miNombreUsuario,
                texto: datosApi.url, // Aquí va la ruta: "uploads/file_123.png"
                id_chat: chatActivoId,
                tipo: datosApi.tipo  // 'Imagen' o 'Archivo'
            });
        } else {
            alert("Error al subir: " + datosApi.error);
        }
    } catch (error) {
        console.error("Error de comunicación al subir archivo:", error);
    }
    
    // Limpiamos el input para poder subir el mismo archivo después si queremos
    inputFile.value = ''; 
});

// ================= VIDEOLLAMADAS (PEERJS) =================
const btnLlamada = document.getElementById('btnIniciarLlamada');
const modalVideo = document.getElementById('modalVideollamada');
const videoLocal = document.getElementById('videoLocal');
const videoRemoto = document.getElementById('videoRemoto');
const btnContestar = document.getElementById('btnContestarLlamada');
const btnColgar = document.getElementById('btnColgarLlamada');
const estadoLlamada = document.getElementById('estadoLlamada');

// 1. Configuramos nuestro "Número telefónico" basado en tu ID de usuario
let miPeer = new Peer('iterex_user_' + miIdUsuario);
let miStream = null;
let llamadaActiva = null;
let quienMeLlama = null;

// Función universal para encender la cámara y mostrar el modal
async function prepararMiCamara() {
    try {
        miStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        videoLocal.srcObject = miStream;
        modalVideo.classList.remove('hidden');
    } catch (err) {
        console.error("Detalle del error de cámara:", err);
        alert("El navegador bloqueó la cámara. Revisa que la URL sea http://localhost y acepta los permisos.");
        colgarLlamada(); 
        throw err; // Esto detiene la ejecución para que no intente timbrar sin cámara
    }
}

// 2. YO HAGO CLIC EN EL BOTÓN DE LLAMAR
btnLlamada.addEventListener('click', async () => {
    if (chatActivoId === null) return;
    
    await prepararMiCamara(); // Enciendo mi cámara
    estadoLlamada.innerText = "Llamando...";
    btnContestar.classList.add('hidden'); // Oculto el botón de contestar para mí
    
    // Le digo a Node.js que le toque el timbre al otro
    socket.emit('iniciar_llamada', { 
        id_chat: chatActivoId, 
        nombre_llamador: miNombreUsuario 
    });
});

// 3. EL OTRO RECIBE EL TIMBRE Y LE SALE EL MODAL
socket.on('llamada_entrante', (datos) => {
    quienMeLlama = datos.id_llamador;
    estadoLlamada.innerText = `📞 Llamada de ${datos.nombre_llamador}`;
    
    // Mostramos el modal y el botón verde INMEDIATAMENTE, sin pedir cámara aún
    modalVideo.classList.remove('hidden');
    btnContestar.classList.remove('hidden'); 
});

// 4. EL OTRO CONTESTA Y PRENDEMOS SU CÁMARA
btnContestar.addEventListener('click', async () => {
    btnContestar.classList.add('hidden'); // Ocultamos el botón verde
    estadoLlamada.innerText = "Conectando cámara...";
    
    try {
        // AHORA SÍ pedimos permiso de cámara (el navegador lo permite porque acabas de dar un clic)
        await prepararMiCamara();
        
        estadoLlamada.innerText = "Conectando...";
        
        // Uso PeerJS para llamar al "número" de quien me timbró
        const llamada = miPeer.call('iterex_user_' + quienMeLlama, miStream);
        gestionarLlamada(llamada);
    } catch (error) {
        estadoLlamada.innerText = "Error con la cámara";
        setTimeout(colgarLlamada, 2000); // Colgamos automáticamente si cancela los permisos
    }
});

// 5. YO RECIBO SU RESPUESTA Y NOS CONECTAMOS
miPeer.on('call', (llamada) => {
    estadoLlamada.innerText = "Conectado";
    llamada.answer(miStream); // Contesto dándole mi cámara
    gestionarLlamada(llamada);
});

function gestionarLlamada(llamada) {
    llamadaActiva = llamada;
    // Cuando PeerJS me trae el video de mi amigo, lo pongo en la pantalla grande
    llamada.on('stream', (streamRemoto) => {
        videoRemoto.srcObject = streamRemoto;
    });
    // Si mi amigo cuelga, yo también cierro todo
    llamada.on('close', colgarLlamada);
}

// 6. CERRAR TODO (COLGAR)
function colgarLlamada() {
    if (llamadaActiva) llamadaActiva.close();
    
    // Apagamos el foquito de la cámara física
    if (miStream) miStream.getTracks().forEach(track => track.stop()); 
    
    videoLocal.srcObject = null;
    videoRemoto.srcObject = null;
    modalVideo.classList.add('hidden');
    
    // Si estaba sonando y colgué antes de contestar, le aviso a Node
    if (quienMeLlama && !llamadaActiva) {
        socket.emit('rechazar_llamada', { id_llamador: quienMeLlama });
    }
    quienMeLlama = null;
    llamadaActiva = null;
}

btnColgar.addEventListener('click', colgarLlamada);

// Escucho si el otro me rechazó la llamada
socket.on('llamada_rechazada', () => {
    alert("La llamada finalizó o fue rechazada.");
    colgarLlamada();
});