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

    io.on('connection', async (socket) => {
      console.log(' Un usuario de ITEREX entró al chat!');

      // persistencia (Cargar historial) ---
      try {
        // Buscamos los mensajes viejos y el nombre de quien los envió
        const [historial] = await pool.execute(`
          SELECT 
            m.Contenido AS texto, 
            m.ID_Usuario_Remitente AS id_usuario, 
            u.Nombre_Usuario AS usuario
          FROM Mensaje m
          JOIN Usuario u ON m.ID_Usuario_Remitente = u.ID_Usuario
          WHERE m.ID_Chat = 1
          ORDER BY m.ID_Mensaje ASC
        `);
        
        // Se los enviamos solo al usuario que acaba de entrar
        socket.emit('historial_mensajes', historial);
      } catch (error) {
        console.error(" Error al cargar historial:", error);
      }
      // ----------------------------------------------

      // Cuando llega un mensaje nuevo...
      socket.on('mensaje_nuevo', async (datos) => {
        try {
          await pool.execute(
            'INSERT INTO Mensaje (ID_Usuario_Remitente, Contenido, ID_Chat) VALUES (?, ?, 1)',
            [datos.id_usuario, datos.texto]
          );
          io.emit('mensaje_nuevo', datos); // Repartimos a todos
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