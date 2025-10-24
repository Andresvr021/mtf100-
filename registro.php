<?php
// Conexión a la base de datos
$servername = "localhost"; // Servidor local
$username   = "root";      // Usuario de la base de datos
$password   = "";          // Contraseña de la base de datos
$dbname     = "mtf";       // Nombre de la base de datos

$conn = new mysqli($servername, $username, $password, $dbname); // Conectar a la DB
if ($conn->connect_error) { // Si falla la conexión
    die("Error de conexión: " . $conn->connect_error); // Muestra error
}

$mensajeRegistro = ""; // Mensaje que se mostrará después de registrar

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Si se envió el formulario
    $nuevo_usuario    = trim($_POST["nuevo_usuario"]); // Limpiar espacios
    $nueva_contraseña = trim($_POST["nueva_contraseña"]); // Limpiar espacios
    $fondos           = trim($_POST["fondos"]); // Limpiar espacios

    // Quitar símbolos de moneda y espacios
    $fondos = preg_replace('/[^0-9,\.]/', '', $fondos);

    if (preg_match('/^[0-9]{1,3}(,[0-9]{3})*\.[0-9]{1,}$/', $fondos)) {
        $fondos = str_replace(',', '', $fondos); // Convertir a formato float
    } elseif (preg_match('/^[0-9]{1,3}(\.[0-9]{3})*,[0-9]{1,}$/', $fondos)) {
        $fondos = str_replace('.', '', $fondos);
        $fondos = str_replace(',', '.', $fondos);
    }

    $fondos = (float)$fondos; // Convertir a número

    // Revisar si el usuario ya existe
    $check = $conn->prepare("SELECT * FROM usuarios WHERE nombre_de_usuario = ?");
    $check->bind_param("s", $nuevo_usuario);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) { // Si ya existe
        $mensajeRegistro = "<div class='error'>El usuario ya existe. Intenta con otro nombre.</div>";
    } else { // Si no existe
        if (strlen($nueva_contraseña) < 8) { // Contraseña corta
            $mensajeRegistro = "<div class='error'>Contraseña demasiado corta.</div>";
        } else { // Registrar usuario
            $sql = $conn->prepare("INSERT INTO usuarios (nombre_de_usuario, contraseña, fondos) VALUES (?, ?, ?)");
            $sql->bind_param("ssd", $nuevo_usuario, $nueva_contraseña, $fondos);

            if ($sql->execute()) { // Si se registra bien
                $mensajeRegistro = "<div class='success'>Usuario registrado correctamente.</div>";
            } else { // Si hay error al registrar
                $mensajeRegistro = "<div class='error'>Error al registrar el usuario.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Para que se vean bien los acentos -->
    <title>MTF - Registrarse</title> <!-- Título de la pestaña -->
    <link rel="icon" href="/mtf/MTF.png" type="image/png"> <!-- Icono -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Móvil -->

    <!-- Evitar cache para que al volver con atrás no pida recargar -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <style>
        :root { --mtf-azul: #00ffff; } /* Color principal */

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Letra */
            margin: 0; /* Quitar margen */
            height: 100vh; /* Toda la pantalla */
            display: flex; /* Flexbox */
            flex-direction: column; /* Arriba a abajo */
            align-items: center; /* Centrar horizontal */
            justify-content: flex-start; /* Arriba */
            background-color: #000; /* Fondo negro */
            color: #fff; /* Texto blanco */
            overflow: hidden; /* Nada de scroll */
        }

        canvas {
            position: fixed; /* Fijo */
            top: 0;
            left: 0;
            z-index: -1; /* Fondo */
        }

        .top-right-button {
            position: absolute; /* Abajo arriba */
            top: 20px;
            right: 20px;
        }

        .top-right-button a {
            text-decoration: none; /* Quitar subrayado */
            padding: 10px 15px;
            background-color: var(--mtf-azul); /* Fondo azul */
            color: #000; /* Texto negro */
            font-weight: bold; /* Negrita */
            border-radius: 5px; /* Bordes redondeados */
            box-shadow: 0 0 10px var(--mtf-azul); /* Sombra */
            transition: 0.3s; /* Animación suave */
        }

        .top-right-button a:hover {
            background-color: #00cccc; /* Cambia azul */
            box-shadow: 0 0 15px var(--mtf-azul); /* Sombra más grande */
            transform: scale(1.05); /* Agrandar un poquito */
        }

        .titulo {
            font-size: 64px; /* Grande */
            font-weight: bold; /* Negrita */
            color: var(--mtf-azul); /* Azul */
            text-shadow: 0 0 12px var(--mtf-azul), 0 0 24px #00ffffaa; /* Brillo */
            margin-top: 40px; /* Separación arriba */
            text-align: center; /* Centrar */
            animation: parpadeo 3s infinite ease-in-out; /* Parpadeo */
        }

        @keyframes parpadeo {
            0%,100% {opacity:1; text-shadow:0 0 12px var(--mtf-azul),0 0 24px #00ffffaa;}
            50% {opacity:0.85; text-shadow:0 0 20px var(--mtf-azul),0 0 40px #00ffffcc;}
        }

        .container {
            background-color: rgba(0,0,0,0.75); /* Fondo semitransparente */
            padding: 25px 30px; /* Espacio interno */
            border-radius: 15px; /* Bordes redondeados */
            box-shadow: 0 0 25px rgba(0,255,255,0.2); /* Sombra */
            width: 380px; /* Ancho fijo */
            margin-top: 30px; /* Separación arriba */
            text-align: center; /* Centrar contenido */
            backdrop-filter: blur(5px); /* Fondo difuminado */
        }

        h2 {color: var(--mtf-azul); margin-bottom: 20px;} /* Subtítulo azul */

        label {font-weight: bold; color:white;} /* Texto labels */

        input {
            width: 90%; /* Ancho input */
            padding: 10px; /* Espacio interno */
            margin: 10px 0; /* Espacio arriba y abajo */
            border: none; /* Sin borde */
            border-radius: 5px; /* Bordes redondeados */
            background: #222; /* Fondo oscuro */
            color: white; /* Texto blanco */
            text-align: center; /* Centrar texto */
            box-shadow: inset 0 0 5px rgba(0,255,255,0.3); /* Sombra interna */
        }

        input:focus {outline:none; box-shadow:0 0 10px var(--mtf-azul);} /* Al seleccionar */

        .botones {
            display:flex; /* Flexbox */
            justify-content:space-between; /* Separar botones */
            gap:10px; /* Espacio entre ellos */
            margin-top:15px; /* Separación arriba */
        }

        .botones button {
            width:48%; /* Cada uno casi la mitad */
            padding:10px;
            border:none;
            background-color: var(--mtf-azul); /* Azul */
            color:#000; /* Texto negro */
            font-weight:bold;
            border-radius:5px;
            cursor:pointer;
            transition:0.3s;
            box-shadow:0 0 10px rgba(0,255,255,0.6);
        }

        .botones button:hover {
            background-color:#00cccc;
            box-shadow:0 0 15px rgba(0,255,255,0.9);
            transform: scale(1.05);
        }

        .error, .success {font-weight:bold; margin-top:10px; text-align:center;} /* Mensajes */
        .error {color:#ff4f4f;}
        .success {color:#4fff91;}

        /* BARRA DE SEGURIDAD DE CONTRASEÑA */
        .password-strength {
            width: 90%;
            height: 10px;
            background: #444;
            border-radius: 5px;
            margin: 5px auto 10px auto;
            overflow: hidden;
        }
        .strength-bar {
            height: 100%;
            width: 0%;
            background-color: red;
            border-radius:5px;
            transition: 0.3s;
        }
        .password-message {
            font-size: 12px;
            color: #ccc;
            text-align:center;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
<canvas id="snow"></canvas> <!-- Fondo con copos -->

<div class="top-right-button">
    <a href="http://localhost/mtf/mtf.php">Ir a Iniciar Sesión</a> <!-- Botón arriba -->
</div>

<div class="titulo">MTF</div> <!-- Logo título -->

<div class="container">
    <h2>Registrarse</h2>
    <form method="POST" onsubmit="return validarFormulario()">
        <label>Nuevo usuario:</label><br>
        <input type="text" name="nuevo_usuario" required><br>

        <label>Contraseña:</label><br>
        <input type="password" name="nueva_contraseña" id="password" required oninput="checkPassword()"><br>

        <div class="password-strength">
            <div id="strength-bar" class="strength-bar"></div>
        </div>
        <div class="password-message" id="password-msg">
            La contraseña debe incluir: mayúscula, minúscula, número y al menos 8 caracteres
        </div>

        <label>Fondos (COP):</label><br>
        <input type="text" id="fondos" name="fondos" required placeholder="Ej: 200,000.00"><br>

        <div class="botones">
            <button type="submit">Registrar</button>
            <button type="button" onclick="history.back()">Regresar</button>
        </div>
    </form>

    <?php if(!empty($mensajeRegistro)) echo $mensajeRegistro; ?> <!-- Mensaje PHP -->
</div>

<script>
// EVITAR CACHE AL VOLVER ATRÁS
window.addEventListener('pageshow', function(event){
    if(event.persisted){ window.location.reload(); } // Recarga si viene del cache
});

// ANIMACIÓN COPOS DE NIEVE
const canvas = document.getElementById('snow');
const ctx = canvas.getContext('2d');
let width, height;
function resize(){ width=canvas.width=window.innerWidth; height=canvas.height=window.innerHeight; }
window.addEventListener('resize', resize);
resize();

const numFlakes=150;
const flakes=[];
for(let i=0;i<numFlakes;i++){ flakes.push({x:Math.random()*width,y:Math.random()*height,r:Math.random()*3+1,d:Math.random()+1}); }

let angle=0;
function drawFlakes(){
    ctx.clearRect(0,0,width,height);
    ctx.fillStyle="#00ffffaa";
    ctx.beginPath();
    for(let i=0;i<numFlakes;i++){
        let f=flakes[i];
        ctx.moveTo(f.x,f.y);
        ctx.arc(f.x,f.y,f.r,0,Math.PI*2,true);
    }
    ctx.fill();
    moveFlakes();
}
function moveFlakes(){
    angle+=0.01;
    for(let i=0;i<numFlakes;i++){
        let f=flakes[i];
        f.y+=Math.pow(f.d,2)+1;
        f.x+=Math.sin(angle)*2;
        if(f.y>height){f.y=0;f.x=Math.random()*width;}
    }
}
setInterval(drawFlakes,33);

// VALIDACIÓN DE CONTRASEÑA
function checkPassword(){
    const pass=document.getElementById('password').value;
    const bar=document.getElementById('strength-bar');
    const msg=document.getElementById('password-msg');

    let strength=0;
    if(pass.length >=8) strength++;
    if(/[A-Z]/.test(pass)) strength++;
    if(/[a-z]/.test(pass)) strength++;
    if(/[0-9]/.test(pass)) strength++;
    if(/[\W]/.test(pass)) strength++;

    bar.style.width=(strength*20)+'%';
    if(strength<=2) bar.style.background='red';
    else if(strength==3 || strength==4) bar.style.background='orange';
    else bar.style.background='green';
}

// REVISAR FORMULARIO ANTES DE ENVIAR
function validarFormulario(){
    const bar=document.getElementById('strength-bar');
    if(bar.style.background!='green'){ alert('La contraseña no cumple con los requisitos de seguridad.'); return false; }
    return true;
}
</script>
</body>
</html>
