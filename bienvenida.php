<?php
session_start(); // Arranca la sesión

// ===== Evitar bug de regresar sin recargar =====
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No guardar cache HTTP 1.0
header("Expires: 0"); // Expira inmediatamente
?>
<!DOCTYPE html>
<html> <!-- Inicio html -->

<html> <!-- Otra etiqueta html repetida, la dejamos por seguridad -->

<head> <!-- Inicio head -->
<link rel="icon" href="/mtf/MTF.png" type="imagen/png"> <!-- Icono pestaña -->
<meta charset="UTF-8"> <!-- Letra acentos -->
<meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->
<title>MTF</title> <!-- Título pestaña -->
<style>
body { 
    margin: 0; /* Quitar margen */
    font-family: Arial, sans-serif; /* Letra normal */
    background-color: #121212; /* Fondo negro */
    color: #ffffff; /* Texto blanco */
    display: flex; /* Flexbox */
    flex-direction: column; /* Columna */
    min-height: 100vh; /* Toda la altura */
    overflow: hidden; /* Evitar scroll */
}
.header { 
    display: flex; /* Flexbox */
    justify-content: space-between; /* Separar espacios */
    align-items: flex-start; /* Arriba */
    background-color: #1e1e1e; /* Fondo header */
    padding: 20px; /* Espacio interno */
    box-shadow: 0 2px 5px rgba(0,0,0,0.5); /* Sombra */
    position: relative; /* Para logo absoluto */
}
.logo { 
    font-size: 60px; /* Tamaño letra */
    font-weight: bold; /* Negrita */
    text-shadow: 0 0 10px #00e5ff; /* Brillo */
    animation: blink 2s infinite; /* Parpadeo */
    cursor: pointer; /* Mano */
    position: absolute; /* Posición */
    bottom: 10px; /* Abajo */
    left: 20px; /* Izquierda */
}
.center-buttons { 
    display: flex; /* Flexbox */
    gap: 10px; /* Espacio entre botones */
    justify-content: center; /* Centrar horizontal */
    flex: 1; /* Ocupa espacio */
    margin-left: 40px; /* Separación izquierda */
}
.right-buttons { 
    display: flex; /* Flexbox */
    gap: 10px; /* Espacio entre botones */
    justify-content: flex-end; /* Derecha */
    align-items: center; /* Centrar vertical */
}
.header button { 
    background-color: #121212; /* Fondo negro */
    color: #00e5ff; /* Texto azul */
    border-radius: 10px; /* Bordes redondos */
    padding: 10px 15px; /* Espacio interno */
    font-size: 14px; /* Tamaño letra */
    cursor: pointer; /* Mano */
    transition: transform 0.2s, background-color 0.2s, color 0.2s; /* Animación */
}
.header button:hover { 
    background-color: #00e5ff; /* Fondo azul al pasar */
    color: #121212; /* Texto negro */
    transform: scale(1.1); /* Agrandar */
}
.username { 
    font-size: 16px; /* Tamaño letra */
    color: #00e5ff; /* Azul */
    font-weight: bold; /* Negrita */
}
@keyframes blink { 
    0%,100% { opacity:1; } /* Visible */
    50% { opacity:0.5; } /* Semi-transparente */
}
.container { 
    display: flex; /* Flexbox */
    justify-content: center; /* Centrar horizontal */
    align-items: flex-start; /* Arriba */
    gap: 20px; /* Separación */
    padding: 40px; /* Espacio interno */
    flex-wrap: wrap; /* Que se ajuste */
    flex: 1; /* Ocupa espacio */
}
.video-container video { 
    width: 100%; /* Ancho completo */
    max-width: 640px; /* Máximo ancho */
    height: auto; /* Mantener proporción */
    border-radius: 8px; /* Bordes redondos */
}
.text-container { 
    max-width: 400px; /* Máximo ancho */
}
.text-container h2, .text-container p { 
    color: #ffffff; /* Texto blanco */
}
.cta button { 
    background-color: #00e5ff; /* Fondo azul */
    border: none; /* Sin borde */
    color: #121212; /* Texto negro */
    padding: 10px 20px; /* Espacio interno */
    font-size: 16px; /* Tamaño letra */
    border-radius: 10px; /* Bordes redondos */
    cursor: pointer; /* Mano */
    transition: transform 0.2s, background-color 0.2s; /* Animación */
    margin-top: 10px; /* Margen arriba */
}
.cta button:hover { 
    background-color: #00bcd4; /* Cambia azul */
    transform: scale(1.1); /* Agrandar */
}
.footer { 
    background-color: #1e1e1e; /* Fondo */
    padding: 10px; /* Espacio interno */
    display: flex; /* Flexbox */
    justify-content: center; /* Centrar horizontal */
    gap: 10px; /* Separación */
}
.footer button { 
    background-color: #00e5ff; /* Fondo azul */
    border: none; /* Sin borde */
    color: #121212; /* Texto negro */
    padding: 6px 12px; /* Espacio interno */
    font-size: 12px; /* Tamaño letra */
    border-radius: 8px; /* Bordes redondos */
    cursor: pointer; /* Mano */
    transition: background-color 0.2s; /* Animación */
}
.footer button:hover { 
    background-color: #00bcd4; /* Azul al pasar */
}
#transition-overlay { 
    position: fixed; /* Fijo pantalla */
    top: 50%; /* Centro vertical */
    left: 50%; /* Centro horizontal */
    width: 100px; /* Tamaño */
    height: 100px; /* Tamaño */
    background-color: #00e5ff; /* Azul */
    border-radius: 50%; /* Círculo */
    transform: translate(-50%, -50%) scale(0); /* Escala 0 inicial */
    z-index: 9999; /* Encima */
    pointer-events: none; /* Ignorar clics */
}
#transition-overlay.animate { 
    animation: expandCircle 1s forwards; /* Animación expandir */
}
@keyframes expandCircle { 
    0% { transform: translate(-50%,-50%) scale(0); opacity:1; } /* Inicio */
    80% { transform: translate(-50%,-50%) scale(20); opacity:1; } /* Medio */
    100% { transform: translate(-50%,-50%) scale(50); opacity:0; } /* Fin */
}
</style>
</head>

<body>
<div id="transition-overlay"></div> <!-- Capa animación -->

<div class="header"> <!-- Header -->
<div class="center-buttons"> <!-- Botones centro -->
<button onclick="navigate('inicio.html')">Misión y Visión</button> <!-- Botón -->
<button onclick="navigate('ideas.html')">Ideas y Metas</button>
<button onclick="navigate('recomendaciones.html')">Recomendaciones</button>
<button onclick="navigate('estrategia.html')">Estrategia MTF</button>
</div>

<div class="right-buttons"> <!-- Botones derecha -->
<?php if (isset($_SESSION['nombre'])): ?> 
    <span class="username">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span> <!-- Nombre -->
<?php else: ?>
    <button onclick="navigate('mtf.php')">Iniciar Sesión</button> <!-- Login -->
    <button onclick="navigate('registro.php')">Registrarse</button> <!-- Registro -->
<?php endif; ?>
</div>

<div class="logo" onclick="location.reload()">MTF</div> <!-- Logo recarga -->
</div> <!-- Fin header -->

<div class="container"> <!-- Contenedor principal -->
<div class="video-container"> <!-- Video -->
<video autoplay muted loop>
<source src="31772-388253161_small.mp4" type="video/mp4"> <!-- Fuente video -->
Tu navegador no soporta la etiqueta de video.
</video>
</div>
<div class="text-container"> <!-- Texto -->
<h2>El Dinero sí Cae de los Árboles... Pero si no lo Riegas Bien se Seca y se lo Lleva el Viento</h2>
<p>Estamos enfocados en administrar, completar y dirigir tus metas, objetivos y ahorros con el fin de tener el mejor monitoreo posible de nuestras finanzas.</p>
<div class="cta"> <!-- Call to action -->
<button onclick="navigate('introduccion.html')">Conocer más</button>
</div>
</div>
</div> <!-- Fin contenedor -->

<div class="footer"> <!-- Footer -->
<button onclick="navigate('contacto.php')">Contacto</button> 
<button onclick="navigate('terminos.php')">Términos y condiciones</button>
<button onclick="navigate('manual.php')">Manual de usuarios</button>
</div>

<script>
function navigate(url) { // Función para animación y navegación
const overlay = document.getElementById('transition-overlay'); // Selecciona capa
overlay.classList.add('animate'); // Agrega clase animación
overlay.style.pointerEvents = 'auto'; // Permitir clics
setTimeout(() => { // Espera animación
window.location.href = url; // Cambia de página
}, 1000); // 1 segundo
}
</script>

</body>
</html>
