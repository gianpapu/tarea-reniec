const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');

const app = express();
const PORT = 3000;

// Middleware
app.use(cors());
app.use(express.json());

// Conexión a MySQL (XAMPP)
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'db_reniec'
});

db.connect(err => {
    if (err) {
        console.error('❌ Error conectando a MySQL:', err);
        return;
    }
    console.log('✅ Conectado a la base de datos MySQL (XAMPP)');
});

// Datos simulados de RENIEC
const datosReniecSimulados = {
    '12345678': {
        dni: '12345678',
        nombres: 'Gianfranc0',
        apellido_paterno: 'Aliaga',
        apellido_materno: 'Caysahuana'
    },
    '87654321': {
        dni: '87654321',
        nombres: 'MARIA ALEJANDRA',
        apellido_paterno: 'LOPEZ',
        apellido_materno: 'SANCHEZ'
    },
    '22334455': {
    dni: '22334455',
    nombres: 'LUCIA FERNANDA',
    apellido_paterno: 'CASTRO',
    apellido_materno: 'MORALES'
},
'33445566': {
    dni: '33445566',
    nombres: 'DIEGO ALEJANDRO',
    apellido_paterno: 'SANCHEZ',
    apellido_materno: 'VARGAS'
},
'44556677': {
    dni: '44556677',
    nombres: 'VALERIA ISABEL',
    apellido_paterno: 'ROJAS',
    apellido_materno: 'FLORES'
},
'55667788': {
    dni: '55667788',
    nombres: 'MIGUEL ANGEL',
    apellido_paterno: 'GUZMAN',
    apellido_materno: 'RAMIREZ'
},
'66778899': {
    dni: '66778899',
    nombres: 'SOFIA ELENA',
    apellido_paterno: 'ORTEGA',
    apellido_materno: 'NUÑEZ'
}
};

// Ruta API: GET /persona/:dni
app.get('/persona/:dni', (req, res) => {
    const dni = req.params.dni;

    if (!/^\d{8}$/.test(dni)) {
        return res.status(400).json({ error: 'El DNI debe tener 8 dígitos numéricos.' });
    }

    // Buscar en la base de datos
    db.query('SELECT * FROM personas WHERE dni = ?', [dni], (err, results) => {
        if (err) {
            return res.status(500).json({ error: 'Error en la base de datos' });
        }

        if (results.length > 0) {
            return res.json(results[0]);
        }

        // Si no está, simular RENIEC
        if (datosReniecSimulados[dni]) {
            const p = datosReniecSimulados[dni];
            // Si no está, simular RENIEC
if (datosReniecSimulados[dni]) {
    const p = datosReniecSimulados[dni];
    db.query(
        'INSERT INTO personas (dni, nombres, apellido_paterno, apellido_materno) VALUES (?, ?, ?, ?)',
        [p.dni, p.nombres, p.apellido_paterno, p.apellido_materno],
        (err) => {
            if (err) return res.status(500).json({ error: 'Error al guardar' });
            // 🔁 Ahora consultamos el registro completo (con fecha_consulta)
            db.query('SELECT * FROM personas WHERE dni = ?', [dni], (err, results) => {
                if (err) return res.status(500).json({ error: 'Error al recuperar datos' });
                res.json(results[0]); // ✅ Devolvemos el registro real de la BD
            });
        }
    );
} else {
    res.status(404).json({ error: 'DNI no encontrado en la simulación' });
}
        } else {
            res.status(404).json({ error: 'DNI no encontrado en la simulación' });
        }
    });
});

// Iniciar servidor
app.listen(PORT, () => {
    console.log(`🚀 API RENIEC simulada corriendo en http://localhost:${PORT}`);
});