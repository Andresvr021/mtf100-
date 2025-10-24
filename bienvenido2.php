<?php
session_start(); // Inicio la sesión para manejar usuarios

// ---- Evitar bug de regresar con el botón del navegador ----
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No cache HTTP 1.0
header("Expires: 0"); // Expira inmediatamente

// ---- Si no hay sesión, volver al login ----
if (!isset($_SESSION["usuario"])) {
    header("Location: mtf.php"); // Redirige al login
    exit(); // Detiene el script
}

// ---- Obtener nombre de usuario desde la sesión (puede ser string o array) ----
if (is_array($_SESSION["usuario"]) && isset($_SESSION["usuario"]["nombre_de_usuario"])) {
    $nombreUsuario = $_SESSION["usuario"]["nombre_de_usuario"]; // Nombre desde array
} else {
    $nombreUsuario = $_SESSION["usuario"]; // Nombre simple
}

// ---- Función para convertir distintos formatos de número a float ----
function parse_number_to_float($value) {
    if ($value === null || $value === '') return 0.0; // Si está vacío, devuelve 0
    if (is_numeric($value)) return floatval($value); // Si ya es número, convertir a float

    $s = trim((string)$value); // Convertir a string y quitar espacios
    $s = str_replace(' ', '', $s); // Quitar espacios internos

    $hasDot = (strpos($s, '.') !== false); // Detecta punto
    $hasComma = (strpos($s, ',') !== false); // Detecta coma

    if ($hasDot && $hasComma) { // Formato 1.234,56
        $s = str_replace('.', '', $s); // Quitar punto
        $s = str_replace(',', '.', $s); // Coma a decimal
        return floatval($s);
    }

    if ($hasComma && !$hasDot) { // Formato 1234,56
        $s = str_replace(',', '.', $s); // Coma a decimal
        return floatval($s);
    }

    if ($hasDot && !$hasComma) { // Formato 1234.56 o 1.234
        if (substr_count($s, '.') > 1) { // Más de un punto
            $s = str_replace('.', '', $s); // Quitar todos
            return floatval($s);
        }
        $pos = strrpos($s, '.'); // Último punto
        if ($pos !== false) {
            $decLen = strlen($s) - $pos - 1; // Dígitos después del punto
            if ($decLen === 3) { // Probable miles
                $s = str_replace('.', '', $s); // Quitar punto
                return floatval($s);
            } else {
                return floatval($s); // Decimal normal
            }
        }
    }

    // fallback: quitar cualquier carácter extraño
    $clean = preg_replace('/[^\d\.\-]/', '', $s);
    if ($clean === '' || $clean === '-') return 0.0;
    return floatval($clean);
}

// ---- Conexión a la base de datos ----
$conexion = new mysqli("localhost", "root", "", "mtf"); // Conectar
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error); // Manejo de error
}
$conexion->set_charset("utf8mb4"); // Charset

// ---- Consultar fondos del usuario ----
$fondos = 0; // Inicializar
$sql = "SELECT fondos FROM usuarios WHERE nombre_de_usuario = ?"; // Query seguro
$stmt = $conexion->prepare($sql);
if ($stmt) {
    $stmt->bind_param("s", $nombreUsuario); // Parámetro seguro
    $stmt->execute(); // Ejecutar
    $stmt->bind_result($fondosRaw); // Obtener resultado raw
    if ($stmt->fetch()) { // Si hay resultado
        $fondos = parse_number_to_float($fondosRaw); // Convertir a float
        if (is_array($_SESSION["usuario"])) {
            $_SESSION["usuario"]["fondos"] = $fondos; // Guardar en sesión
        }
    }
    $stmt->close(); // Cerrar statement
}
$conexion->close(); // Cerrar conexión

// ---- Manejo logout ----
$logoutMessage = false; // Flag de mensaje
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"])) {
    session_unset(); // Limpiar sesión
    session_destroy(); // Destruir sesión
    $logoutMessage = true; // Activar mensaje
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" href="/mtf/MTF.png" type="imagen/png"> <!-- Icono -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MTF</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            background-color: #1e1e1e;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
            position: relative;
        }
        .logo {
            font-size: 60px;
            font-weight: bold;
            text-shadow: 0 0 10px #00e5ff;
            animation: blink 2s infinite;
            cursor: pointer;
            position: absolute;
            bottom: 10px;
            left: 20px;
        }
        .center-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex: 1;
            margin-left: 10px;
        }
        .center-buttons button {
            background-color: #00e5ff; /* azul neón */
            color: #121212;
            border: none;
            border-radius: 10px;
            padding: 10px 15px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .center-buttons button:hover {
            transform: scale(1.1);
        }
        .right-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            align-items: center;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            color: #00e5ff;
            font-weight: bold;
        }
        .fondos-info {
            font-size: 14px;
            color: #ffffff;
            background: #00e5ff20;
            padding: 4px 8px;
            border-radius: 8px;
        }
        .logout-btn {
            background-color: #00e5ff; /* azul neón */
            border: none;
            color: #121212;
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .logout-btn:hover {
            transform: scale(1.1);
        }
        @keyframes blink {
            0%,100% { opacity:1; }
            50% { opacity:0.5; }
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 20px;
            padding: 40px;
            flex-wrap: wrap;
            flex: 1;
        }
        .video-container video {
            width: 100%;
            max-width: 640px;
            height: auto;
            border-radius: 8px;
        }
        .text-container {
            max-width: 400px;
        }
        .text-container h2, .text-container p {
            color: #ffffff;
        }
        .cta button {
            background-color: #00e5ff; /* azul neón */
            border: none;
            color: #121212;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.2s;
            margin-top: 10px;
        }
        .cta button:hover {
            transform: scale(1.1);
        }
        .footer {
            background-color: #1e1e1e;
            padding: 10px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .footer button {
            background-color: #00e5ff; /* azul neón */
            border: none;
            color: #121212;
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 8px;
            cursor: pointer;
        }
        .footer button:hover {
            transform: scale(1.1);
        }
        #transition-overlay {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 100px;
            height: 100px;
            background-color: #00e5ff;
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            z-index: 9999;
            pointer-events: none;
        }
        #transition-overlay.animate {
            animation: expandCircle 1s forwards;
        }
        @keyframes expandCircle {
            0% { transform: translate(-50%, -50%) scale(0); opacity:1; }
            80% { transform: translate(-50%, -50%) scale(20); opacity:1; }
            100% { transform: translate(-50%, -50%) scale(50); opacity:0; }
        }
        .logout-message {
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #1e1e1e;
            color: #00e5ff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0,229,255,0.7);
            display: none;
        }
        .logout-message button {
            margin-top: 15px;
            padding: 8px 16px;
            background:#00e5ff; /* azul neón */
            border:none;
            border-radius:8px;
            font-weight:bold;
            cursor:pointer;
        }
        .logout-message button:hover {
            background:#00bcd4;
        }
    </style>
</head>
<body>
    <div id="transition-overlay"></div>
    <div class="header">
        <div class="center-buttons">
            <button onclick="navigate('actualizarfondos.php')">Actualizar fondos</button>
            <button onclick="navigate('chat.php')">Chat bot</button>
            <button onclick="navigate('estrategia.php')">Estrategia MTF</button>
        </div>
        <div class="right-buttons" id="user-actions">
            <div class="user-info">
                <span class="fondos-info">Fondos: $<?php echo number_format($fondos, 0, ',', '.'); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/>
                </svg>
                <?php echo htmlspecialchars($nombreUsuario); ?>
                <form action="bienvenido2.php" method="post" style="display:inline;">
                    <input type="hidden" name="logout" value="1">
                    <button type="submit" class="logout-btn">Cerrar sesión</button>
                </form>
            </div>
        </div>
        <div class="logo" onclick="location.reload()">MTF</div>
    </div>

    <div class="container">
        <div class="video-container">
            <video autoplay muted loop>
                <source src="31772-388253161_small.mp4" type="video/mp4">
                Tu navegador no soporta video.
            </video>
        </div>
        <div class="text-container">
            <h2>El Dinero sí Cae de los Árboles... Pero si no lo Riegas Bien se Seca y se lo Lleva el Viento</h2>
            <p>Estamos enfocados en administrar, completar y dirigir tus metas, objetivos y ahorros con el fin de tener el mejor monitoreo posible de nuestras finanzas.</p>
            <div class="cta">
                <button onclick="navigate('introduccion2.php')">Conocer más</button>
            </div>
        </div>
    </div>

    <div class="footer"> <!-- Footer -->
<button onclick="navigate('contacto.php')">Contacto</button> 
<button onclick="navigate('terminos.php')">Términos y condiciones</button>
<button onclick="navigate('manual.php')">Manual de usuarios</button>
</div>

    <div class="logout-message" id="logoutMessage">
        Sesión cerrada exitosamente.
        <br>
        <button onclick="window.location.href='bienvenida.php'">Continuar</button>
    </div>

    <script>
        function navigate(url) {
            const overlay = document.getElementById('transition-overlay');
            overlay.classList.remove('animate');
            void overlay.offsetWidth;
            overlay.classList.add('animate');
            overlay.style.pointerEvents = 'auto';
            setTimeout(() => {
                overlay.classList.remove('animate');
                overlay.style.pointerEvents = 'none';
                window.location.href = url;
            }, 1000);
        }

        <?php if ($logoutMessage): ?>
            const msg = document.getElementById("logoutMessage");
            msg.style.display = "block";
            setTimeout(() => {
                msg.querySelector("button").style.display = "inline-block";
            }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
