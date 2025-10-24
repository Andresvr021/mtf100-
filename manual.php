<?php
session_start(); // Arranca sesión

// ===== Evitar bug de regresar sin recargar =====
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No guardar cache HTTP 1.0
header("Expires: 0"); // Expira inmediatamente
?>
<!DOCTYPE html>
<html lang="es"> <!-- Inicio html -->
<head> <!-- Inicio head -->
<meta charset="UTF-8"> <!-- Codificación -->
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->
<title>Manual de Usuario - MTF</title> <!-- Título pestaña -->

<style>
:root { 
    --mtf-blue:#00e5ff; /* Azul MTF */
    --bg-dark:#0c0c0c; /* Fondo oscuro */
    --glow: rgba(0,229,255,0.6); /* Brillo */
}

body { 
    margin: 0; /* Quitar margen */
    font-family: Arial, sans-serif; /* Letra normal */
    background-color: var(--bg-dark); /* Fondo */
    color: var(--mtf-blue); /* Texto azul */
    display: flex; /* Flexbox */
    flex-direction: column; /* Columna */
    align-items: center; /* Centrar horizontal */
    padding: 30px 10px; /* Espacio interno */
    min-height: 100vh; /* Altura mínima */
    box-sizing: border-box; /* Tamaño incluye padding */
}

h1 { 
    font-size: 50px; /* Tamaño letra */
    margin: 10px 0 15px 0; /* Margen */
    text-align: center; /* Centrar */
    color: var(--mtf-blue); /* Azul */
    text-shadow: 0 0 12px var(--mtf-blue); /* Brillo */
    letter-spacing: 2px; /* Espacio entre letras */
    cursor: default; /* Cursor normal */
}

h2 { 
    font-size: 20px; /* Tamaño letra */
    text-align: center; /* Centrar */
    color: var(--mtf-blue); /* Azul */
    text-shadow: 0 0 6px var(--mtf-blue); /* Brillo */
    margin-bottom: 25px; /* Margen abajo */
}

.video-container { 
    width: 90%; /* Ancho 90% */
    max-width: 900px; /* Máximo ancho */
    border-radius: 12px; /* Bordes redondos */
    overflow: hidden; /* Ocultar overflow */
    box-shadow: 0 0 25px var(--glow); /* Sombra brillante */
    border: 1px solid rgba(0,229,255,0.25); /* Borde azul transparente */
    animation: fadeIn 1.2s ease-in-out; /* Animación */
}

iframe, video { 
    width: 100%; /* Ancho completo */
    height: 500px; /* Altura fija */
    border: none; /* Sin borde */
}

@keyframes fadeIn { 
    from {opacity:0; transform: translateY(10px);} /* Inicio */
    to {opacity:1; transform: translateY(0);} /* Fin */
}
</style>
</head>

<body>
<h1>MTF</h1> <!-- Título grande -->
<h2>Manual de Usuario - Video Guía</h2> <!-- Subtítulo -->

<div class="video-container"> <!-- Contenedor video -->
<iframe src="https://www.youtube.com/embed/XXXXXXXX" <!-- Video YouTube -->
title="Manual de Usuario MTF" allowfullscreen></iframe> <!-- Permitir pantalla completa -->
</div>

</body>
</html>
