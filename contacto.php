<?php
session_start(); // Arranca sesión

// ===== Evitar bug de regresar sin recargar =====
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No guardar cache HTTP 1.0
header("Expires: 0"); // Expira inmediatamente
?>
<!DOCTYPE html>
<html lang="es"> <!-- Inicio del HTML -->
<head> <!-- Inicio head -->
<meta charset="UTF-8"> <!-- Codificación -->
<link rel="icon" href="/mtf/MTF.png" type="imagen/png"> <!-- Icono pestaña -->
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->
<title>Contacto - Meta Financiera</title> <!-- Título pestaña -->

<style>
:root {
    --mtf-blue:#00e5ff; /* Azul MTF */
    --bg-dark:#0c0c0c; /* Fondo oscuro */
    --card:#131313; /* Fondo tarjeta */
    --glow: rgba(0,229,255,0.6); /* Brillo */
}

body {
    margin: 0; /* Quitar margen */
    font-family: Arial, sans-serif; /* Fuente */
    background-color: var(--bg-dark); /* Fondo */
    color: var(--mtf-blue); /* Texto azul */
    display: flex; /* Flexbox */
    justify-content: center; /* Centrar horizontal */
    align-items: center; /* Centrar vertical */
    padding: 20px; /* Espacio interno */
    height: 100vh; /* Altura completa */
    box-sizing: border-box; /* Tamaño incluye padding */
}

.contact-container {
    background: var(--card); /* Fondo tarjeta */
    width: 450px; /* Ancho fijo */
    max-width: 95%; /* Máximo ancho */
    padding: 26px; /* Espacio interno */
    border-radius: 12px; /* Bordes redondeados */
    box-shadow: 0 0 25px var(--glow); /* Sombra brillante */
    border: 1px solid rgba(0,229,255,0.2); /* Borde azul suave */
    animation: fadeIn 1.2s ease-in-out; /* Animación */
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);} /* Inicio */
    to {opacity:1; transform: translateY(0);} /* Fin */
}

h1 {
    font-size: 45px; /* Tamaño título */
    margin: 0; /* Sin margen */
    text-align: center; /* Centrar */
    color: var(--mtf-blue); /* Azul MTF */
    text-shadow: 0 0 12px var(--mtf-blue); /* Brillo */
    letter-spacing: 2px; /* Espacio letras */
}

h2 {
    text-align: center; /* Centrar */
    font-size: 18px; /* Tamaño subtítulo */
    margin-top: 8px; /* Margen superior */
    color: var(--mtf-blue); /* Azul */
    text-shadow: 0 0 6px var(--mtf-blue); /* Brillo */
}

.info-box {
    margin-top: 18px; /* Margen superior */
    background: #0a0a0a; /* Fondo */
    border-left: 3px solid var(--mtf-blue); /* Línea azul izquierda */
    padding: 12px; /* Espacio interno */
    border-radius: 6px; /* Bordes redondeados */
    font-size: 14px; /* Tamaño letra */
    color: #bffaff; /* Texto azul claro */
    text-shadow: 0 0 6px rgba(0,229,255,0.5); /* Brillo */
}

.email-box {
    margin-top: 18px; /* Margen superior */
    padding: 14px; /* Espacio interno */
    background:#0b1a1c; /* Fondo azul oscuro */
    border: 1px solid rgba(0,229,255,0.4); /* Borde azul */
    border-radius: 8px; /* Bordes redondeados */
    text-align: center; /* Centrar texto */
    font-size: 17px; /* Tamaño letra */
    font-weight: bold; /* Negrita */
    text-shadow: 0 0 8px var(--mtf-blue); /* Brillo */
}

.schedule {
    text-align: center; /* Centrar texto */
    margin-top: 20px; /* Margen superior */
    font-size: 14px; /* Tamaño letra */
    color:#9feff8; /* Azul claro */
}

.footer-tip {
    font-size: 12px; /* Tamaño letra pequeño */
    text-align: center; /* Centrar texto */
    margin-top: 14px; /* Margen superior */
    color: rgba(0,229,255,0.6); /* Azul transparente */
}
</style>
</head>

<body>
<div class="contact-container"> <!-- Contenedor principal -->
    <h1>MTF</h1> <!-- Título -->
    <h2>Contacto - Meta Financiera</h2> <!-- Subtítulo -->

    <div class="email-box"> <!-- Correo -->
        📩 <br>
        <span style="font-size:19px;">metafinanciera06@gmail.com</span>
    </div>

    <div class="info-box"> <!-- Cómo escribir mensaje -->
        ✏️ <strong>Cómo redactar tu mensaje:</strong><br><br>
        • Tu nombre completo<br>
        • Motivo del mensaje (pregunta, asesoría, sugerencia)<br>
        • Explicación breve del caso o consulta<br>
        • <strong>Correo alternativo</strong> donde podamos enviarte la respuesta
    </div>

    <div class="schedule"> <!-- Horario -->
        🕒 <strong>Horario de atención:</strong><br>
        Lunes a Sábado<br>
        <strong>8:00 am - 6:00 pm</strong>
    </div>

    <div class="footer-tip"> <!-- Nota final -->
        Respondemos únicamente al correo que nos indiques en tu mensaje.
    </div>
</div>
</body>
</html>
