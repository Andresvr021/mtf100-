<?php
session_start(); // Iniciar sesión para poder usar $_SESSION

if (!isset($_SESSION["usuario"])) { // Si no hay usuario logueado
    header("Location: mtf.php"); // Redirige al login
    exit(); // Salir del script
}

$usuario = $_SESSION["usuario"]; // Guardar datos del usuario en variable
$nombre_usuario = $usuario["nombre_de_usuario"]; // Sacar el nombre
$fondos_usuario = $usuario["fondos"]; // Sacar los fondos
?>

<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" href="/mtf/MTF.png" type="imagen/png"> <!-- Icono pestaña -->
<meta charset="UTF-8"> <!-- Acentos correctos -->
<title>MTF - Bienvenida</title> <!-- Título de la página -->
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->

<style>
body { 
    margin: 0; /* Quitar margen */
    font-family: Arial, sans-serif; /* Letra bonita */
    background: linear-gradient(135deg, #000010, #001f1f, #000010); /* Fondo degradado */
    background-size: 400% 400%; /* Tamaño del fondo */
    animation: fondoAnimado 20s ease infinite; /* Animación fondo */
    color: white; /* Texto blanco */
    overflow: hidden; /* Nada de scroll */
    position: relative; /* Para los iconos */
}

@keyframes fondoAnimado {
    0% { background-position: 0% 50%; } /* Inicio */
    50% { background-position: 100% 50%; } /* Medio */
    100% { background-position: 0% 50%; } /* Fin */
}

.background-graph {
    position: absolute; /* Fijo en pantalla */
    top: 0; left: 0; /* Arriba izquierda */
    width: 100%; height: 100%; /* Todo el espacio */
    z-index: -1; /* Fondo atrás */
    pointer-events: none; /* No interfiere */
}

svg { width: 100%; height: 100%; } /* SVG ocupa todo el div */

.line { 
    fill: none; /* Sin relleno */
    stroke: #00ffff; /* Color de línea */
    stroke-width: 3; /* Grosor */
    stroke-linejoin: round; /* Bordes redondeados */
    stroke-linecap: round; /* Bordes redondeados */
    opacity: 0.8; /* Semi transparente */
    animation: move 20s linear infinite; /* Animación de movimiento */
    marker-end: url(#flecha); /* Flecha al final */
}

.line.alt { 
    stroke: #00ffff; /* Color azul */
    opacity: 0.8; /* Transparencia */
    stroke-dasharray: 6,4; /* Líneas punteadas */
    animation-duration: 25s; /* Más lento */
    marker-end: url(#flecha); /* Flecha */
}

.line.extra { 
    stroke: #ff0000; /* Color rojo */
    opacity: 0.8; /* Transparente */
    stroke-dasharray: 3,6; /* Punteado diferente */
    animation-duration: 30s; /* Más lento */
    marker-end: url(#flecha); /* Flecha */
}

@keyframes move { 
    from { transform: translateX(0); } /* Inicio */
    to { transform: translateX(-200px); } /* Mover a la izquierda */
}

.fin-icon { 
    position: absolute; /* Fijo */
    font-size: 32px; /* Tamaño emoji */
    color: #00ffff; /* Azul */
    animation: flotar 4s ease-in-out infinite; /* Flotar */
    z-index: 1; /* Encima de fondo */
}

.fin-icon.dolar { top: 12%; left: 5%; animation-delay: 0s; } /* Posición $ */
.fin-icon.flecha { top: 10%; right: 6%; animation-delay: 1s; } /* Posición gráfico */
.fin-icon.grafico { bottom: 22%; left: 20%; animation-delay: 2s; } /* Posición gráfico */
.fin-icon.euro { bottom: 16%; right: 20%; animation-delay: 3s; } /* Posición € */
.fin-icon.billetera { top: 50%; left: 3%; animation-delay: 4s; } /* Posición billetera */
.fin-icon.dolar-sign { bottom: 35%; right: 12%; animation-delay: 2.5s; } /* Posición $ secundario */

@keyframes flotar { 
    0%,100% { transform: translateY(0); } /* Arriba y abajo */
    50% { transform: translateY(-10px); } /* Subir */
}

.contenido { 
    display: flex; /* Flexbox */
    flex-direction: column; /* Vertical */
    justify-content: center; /* Centrar vertical */
    align-items: center; /* Centrar horizontal */
    z-index: 2; /* Encima de fondo */
    text-align: center; /* Centrar texto */
    margin-top: 130px; /* Separación arriba */
}

h2 { 
    font-size: 32px; /* Grande */
    color: #00ffff; /* Azul */
    margin-bottom: 20px; /* Separación */
    font-weight: bold; /* Negrita */
}

.resultado { 
    margin-top: 20px; /* Separación */
    font-size: 24px; /* Mediano */
    font-weight: bold; /* Negrita */
    color: #00ffff; /* Azul */
    background-color: rgba(0, 0, 0, 0.4); /* Fondo transparente */
    padding: 15px 30px; /* Espacio interno */
    border-radius: 12px; /* Bordes redondeados */
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.3); /* Sombra */
}

.btn-continuar { 
    background-color: transparent; /* Transparente */
    border: 3px solid #00ffff; /* Borde azul */
    color: #00ffff; /* Texto azul */
    padding: 20px 50px; /* Espacio */
    font-size: 24px; /* Grande */
    font-weight: bold; /* Negrita */
    border-radius: 50px; /* Redondo */
    cursor: pointer; /* Mano al pasar */
    transition: 0.4s ease; /* Animación suave */
    margin-top: 40px; /* Separación */
    box-shadow: 0 0 20px rgba(0, 255, 255, 0.3); /* Sombra */
}

.btn-continuar:hover { 
    background-color: #00ffff; /* Fondo azul al pasar */
    color: #000010; /* Texto negro */
    box-shadow: 0 0 30px rgba(0, 255, 255, 0.8); /* Sombra más grande */
    transform: scale(1.1); /* Agrandar */
}

.footer { 
    margin-top: 60px; /* Separación */
    padding: 20px; /* Espacio interno */
    text-align: center; /* Centrar */
    background: #111; /* Fondo oscuro */
    color: #00ffff; /* Azul */
    box-shadow: 0 0 20px rgba(0,255,255,0.1); /* Sombra */
    width: 100%; /* Ancho completo */
    position: relative; /* Relativo */
}

.footer img { 
    width: 100px; /* Tamaño imagen */
    margin: 10px auto; /* Centrar vertical */
    display: block; /* Bloque */
    filter: drop-shadow(0 0 5px cyan); /* Sombra */
    animation: moverse 2s ease-in-out infinite; /* Animación arriba abajo */
}

.footer .frase { 
    font-style: italic; /* Cursiva */
    margin-top: 10px; /* Separación */
}

@keyframes moverse { 
    0%, 100% { transform: translateY(0); } /* Inicio y fin */
    50% { transform: translateY(-10px); } /* Subir */
}
</style>
</head>
<body>
<!-- Fondo animado -->
<div class="background-graph">
<svg viewBox="0 0 1000 500" preserveAspectRatio="none">
<defs>
<marker id="flecha" viewBox="0 0 10 10" refX="5" refY="5" orient="auto">
<path d="M 0 0 L 10 5 L 0 10 z" fill="#00ffff" />
</marker>
</defs>
<polyline class="line" points="0,300 100,250 200,280 300,200 400,220 500,180 600,210 700,160 800,190 900,150 1000,170" />
<polyline class="line alt" points="0,320 100,270 200,300 300,220 400,240 500,200 600,230 700,180 800,210 900,170 1000,190" />
<polyline class="line" points="0,400 100,380 200,420 300,370 400,400 500,360 600,390 700,340 800,370 900,330 1000,350" />
<polyline class="line extra" points="0,250 100,200 200,230 300,180 400,200 500,170 600,200 700,150 800,180 900,140 1000,160" />
</svg>
</div>

<!-- Iconos animados -->
<div class="fin-icon dolar">💰</div>
<div class="fin-icon flecha">📈</div>
<div class="fin-icon grafico">📊</div>
<div class="fin-icon euro">€</div>
<div class="fin-icon billetera">💼</div>
<div class="fin-icon dolar-sign">$</div>

<!-- Contenido principal -->
<div class="contenido">
<h2>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?>!</h2> <!-- Nombre del usuario -->
<div class="resultado">
Fondos disponibles: <?php echo htmlspecialchars($fondos_usuario); ?> <strong>COP</strong> <!-- Fondos -->
</div>
<button class="btn-continuar" onclick="window.location.href='bienvenido2.php'">Continuar</button> <!-- Botón continuar -->
</div>

<!-- Footer -->
<div class="footer">
<img src="https://img.icons8.com/fluency/96/money-bag.png" alt="Ahorro e inversión">
<div class="frase">"Ahorra hoy, invierte mañana, prospera siempre."</div>
</div>

</body>
</html>
