<?php
$mensaje = '';
$persona = null;

if ($_POST) {
    $dni = trim($_POST['dni']);

    if (strlen($dni) == 8 && ctype_digit($dni)) {
        $url = "http://localhost:3000/persona/" . $dni;
        $context = stream_context_create([
            "http" => ["ignore_errors" => true]
        ]);
        $respuesta = file_get_contents($url, false, $context);

        if ($respuesta === false) {
            $mensaje = "❌ Error: No se pudo conectar con la API de Node.js. ¿Está corriendo el servidor?";
        } else {
            $datos = json_decode($respuesta, true);
            if (is_array($datos) && isset($datos['error'])) {
                $mensaje = "⚠️ " . htmlspecialchars($datos['error']);
            } elseif (is_array($datos) && isset($datos['dni'])) {
                $persona = $datos;
                $mensaje = "✅ Datos obtenidos y guardados correctamente.";
            } else {
                $mensaje = "❌ Respuesta inesperada de la API.";
            }
        }
    } else {
        $mensaje = "❌ El DNI debe tener 8 dígitos numéricos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta RENIEC - Simulación Educativa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e6eeff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 30px 20px 40px;
            color: #2d3748;
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
            max-width: 600px;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #1a3a6c, #2c5282);
            color: white;
            border-radius: 50%;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 16px;
            box-shadow: 0 4px 12px rgba(44, 82, 130, 0.25);
        }

        h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a3a6c;
            line-height: 1.3;
        }

        .subtitle {
            color: #4a5568;
            margin-top: 8px;
            font-size: 16px;
        }

        .container {
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 520px;
            padding: 36px;
            margin-top: 10px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #2d3748;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus {
            border-color: #3182ce;
            box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.2);
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3182ce, #2c5282);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s;
            margin-top: 20px;
        }

        button:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        button:active {
            transform: translateY(0);
        }

        .message {
            margin: 24px 0;
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
        }

        .success {
            background: #e6f7ee;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .person-data {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px;
            margin-top: 24px;
        }

        .person-data h3 {
            text-align: center;
            margin-bottom: 18px;
            color: #1a3a6c;
            font-size: 20px;
            font-weight: 700;
        }

        .person-data p {
            margin: 10px 0;
            font-size: 15px;
            color: #4a5568;
        }

        .person-data strong {
            color: #1a202c;
            display: inline-block;
            min-width: 170px;
        }

        @media (max-width: 520px) {
            .container {
                padding: 26px;
            }
            h1 {
                font-size: 24px;
            }
            .person-data strong {
                min-width: auto;
                display: block;
                margin-bottom: 4px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="header-badge">R</div>
        <h1>Consulta de DNI - Simulación RENIEC</h1>
        <p class="subtitle">Sistema educativo con Node.js, PHP y MySQL</p>
    </div>

    <div class="container">
        <form method="POST">
            <label for="dni">Ingresa un DNI (8 dígitos):</label>
            <input type="text" id="dni" name="dni" maxlength="8" required>
            <button type="submit">Consultar DNI</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="message <?php 
                if (strpos($mensaje, '✅') !== false) echo 'success';
                elseif (strpos($mensaje, '⚠️') !== false || strpos($mensaje, '❌') !== false) echo 'error';
            ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>

        <?php if ($persona): ?>
            <div class="person-data">
                <h3>📄 Datos de la persona</h3>
                <p><strong>DNI:</strong> <?php echo htmlspecialchars($persona['dni']); ?></p>
                <p><strong>Nombres:</strong> <?php echo htmlspecialchars($persona['nombres']); ?></p>
                <p><strong>Apellido Paterno:</strong> <?php echo htmlspecialchars($persona['apellido_paterno']); ?></p>
                <p><strong>Apellido Materno:</strong> <?php echo htmlspecialchars($persona['apellido_materno']); ?></p>
                <p><strong>Fecha de consulta:</strong> <?php echo htmlspecialchars($persona['fecha_consulta'] ?? '—'); ?></p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>