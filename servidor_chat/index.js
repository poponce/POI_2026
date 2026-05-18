const express = require('express');
const { createServer } = require('node:http');
const { Server } = require('socket.io');
const cors = require('cors');
const mysql = require('mysql2/promise');

const app = express();
app.use(cors());
const server = createServer(app);

const io = new Server(server, {
  cors: { origin: "*", methods: ["GET", "POST"] }
});

const dbConfig = {
  host: 'localhost',
  user: 'root',
  password: 'admin', // Tu contraseña
  database: 'POI_2026'
};

async function iniciarServidor() {
  try {
    const pool = mysql.createPool(dbConfig);
    console.log(" Conexión a MySQL exitosa!");

    // ESTA LÍNEA DEBE ESTAR JUSTO DESPUÉS DEL io.on('connection')
    io.on('connection', async (socket) => {
        let miIdLocal = null; // ¡Aquí adentro!

        // 1. Cuando entran
        socket.on('conectar_buscapersonas', async (mi_id) => {
            miIdLocal = mi_id;
            socket.join(`buscapersonas_${mi_id}`);
            
            try {
                await pool.execute('UPDATE Usuario SET Estado_Conexion = TRUE WHERE ID_Usuario = ?', [mi_id]);

                const [misChats] = await pool.execute(`
                    SELECT c.ID_Chat FROM Chat c
                    JOIN Participantes_Chat pc ON c.ID_Chat = pc.ID_Chat
                    WHERE c.Tipo = 'Privado' AND pc.ID_Usuario = ?
                `, [mi_id]);

                const idsChats = misChats.map(row => row.ID_Chat);
                // Le agregamos un log para ver en la terminal negra si sí está avisando
                console.log(`🟢 Usuario ${mi_id} EN LÍNEA. Encendiendo sus chats:`, idsChats);
                
                socket.broadcast.emit('amigo_se_conecto', idsChats);
            } catch (error) { console.error("Error BD:", error); }
        });

        // 2. Cuando cierran la pestaña o pierden internet
        socket.on('disconnect', async () => {
            if (miIdLocal) {
                try {
                    await pool.execute('UPDATE Usuario SET Estado_Conexion = FALSE WHERE ID_Usuario = ?', [miIdLocal]);

                    const [misChats] = await pool.execute(`
                        SELECT c.ID_Chat FROM Chat c
                        JOIN Participantes_Chat pc ON c.ID_Chat = pc.ID_Chat
                        WHERE c.Tipo = 'Privado' AND pc.ID_Usuario = ?
                    `, [miIdLocal]);

                    const idsChats = misChats.map(row => row.ID_Chat);
                    console.log(`🔴 Usuario ${miIdLocal} DESCONECTADO. Apagando sus chats:`, idsChats);
                    
                    socket.broadcast.emit('amigo_se_desconecto', idsChats);
                } catch (error) { console.error("Error BD:", error); }
            }
        });

        // ================= EL TIMBRE DE VIDEOLLAMADAS =================
        // 1. Alguien inicia la llamada
        socket.on('iniciar_llamada', async (datos) => {
            try {
                // Buscamos quién es la OTRA persona en este chat privado
                const [miembros] = await pool.execute(
                    'SELECT ID_Usuario FROM Participantes_Chat WHERE ID_Chat = ? AND ID_Usuario != ?',
                    [datos.id_chat, miIdLocal]
                );
                
                if (miembros.length > 0) {
                    const idOtro = miembros[0].ID_Usuario;
                    // Le tocamos el timbre a esa persona
                    socket.to(`buscapersonas_${idOtro}`).emit('llamada_entrante', {
                        id_llamador: miIdLocal,
                        nombre_llamador: datos.nombre_llamador
                    });
                }
            } catch (error) { console.error("Error al timbrar:", error); }
        });

        // 2. Alguien colgó antes de contestar o rechazó
        socket.on('rechazar_llamada', (datos) => {
             socket.to(`buscapersonas_${datos.id_llamador}`).emit('llamada_rechazada');
        });
        
        // ... (tus otros eventos de mensaje_nuevo y entrar_chat siguen aquí abajo)
    // 2. Alguien avisa que creó un chat nuevo
    socket.on('notificar_nuevo_chat', (datos) => {
        // Le mandamos la alerta SOLO a la otra persona
        io.to(`buscapersonas_${datos.id_receptor}`).emit('te_crearon_un_chat', datos);
    });
    // ============================================================

      console.log(' Un usuario entró a ITEREX!');

      // 1. CUANDO EL USUARIO DA CLIC EN UN CHAT DE LA BARRA LATERAL
      socket.on('entrar_chat', async (id_chat) => {
        // Desconectamos al usuario de salas anteriores para que no se le crucen los mensajes
        Array.from(socket.rooms).forEach(room => {
            if(room !== socket.id) socket.leave(room);
        });

        // Lo metemos a la nueva sala exclusiva de este chat
        socket.join(`sala_${id_chat}`);
        console.log(`🚪 Usuario entró a la sala_${id_chat}`);

        try {
          // Buscamos el historial dinámicamente usando el ID correcto (?)
          const [historial] = await pool.execute(`
            SELECT m.Contenido AS texto, m.ID_Usuario_Remitente AS id_usuario, u.Nombre_Usuario AS usuario, m.Tipo_Contenido AS tipo
            FROM Mensaje m
            JOIN Usuario u ON m.ID_Usuario_Remitente = u.ID_Usuario
            WHERE m.ID_Chat = ?
            ORDER BY m.ID_Mensaje ASC
          `, [id_chat]);
          
          socket.emit('historial_mensajes', historial);
        } catch (error) {
          console.error(" Error al cargar historial:", error);
        }
      });

      // 2. CUANDO ALGUIEN ENVÍA UN MENSAJE
      socket.on('mensaje_nuevo', async (datos) => {
        try {
          // Guardamos con el ID_Chat y el Tipo_Contenido
          await pool.execute(
            'INSERT INTO Mensaje (ID_Usuario_Remitente, Contenido, ID_Chat, Tipo_Contenido) VALUES (?, ?, ?, ?)',
            [datos.id_usuario, datos.texto, datos.id_chat, datos.tipo || 'Texto']
          );
          
          // LA MAGIA: io.to() envía el mensaje SOLO a los que están en esa sala
          io.to(`sala_${datos.id_chat}`).emit('mensaje_nuevo', datos);
        } catch (error) {
          console.error(" ERROR AL GUARDAR EN BD:", error.message);
        }
      });

      socket.on('disconnect', () => console.log(' Desconectado'));
    });

    server.listen(3000, () => console.log(' chismoso listo en puerto 3000'));

  } catch (error) {
    console.error(" Error fatal:", error);
  }

}

iniciarServidor();