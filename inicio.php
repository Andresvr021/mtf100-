<!DOCTYPE html> <!-- Indica que estamos usando HTML5 -->
<html lang="es"> <!-- Idioma principal de la página es español -->
<head>
  <link rel="icon" href="/MTF/MTF.png" type="image/png"> <!-- Icono de la pestaña -->
  <meta charset="UTF-8"> <!-- Codificación de caracteres -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Adaptación a móviles -->
  <title>Meta Financiera</title> <!-- Título que aparece en la pestaña -->

  <style>
    /* Estilos generales de la página */
    body {
      margin: 0; /* Quitar margen por defecto */
      font-family: Arial, sans-serif; /* Tipografía principal */
      background-color: #121212; /* Fondo oscuro */
      color: #ffffff; /* Color de texto por defecto */
      display: flex; /* Usamos flex para columna */
      flex-direction: column; /* Dirección vertical */
      min-height: 100vh; /* Altura mínima igual a la ventana */
      background-image: url('background.jpg'); /* Imagen de fondo */
      background-size: cover; /* Ajusta la imagen al contenedor */
      background-position: center; /* Centrar la imagen */
      overflow-x: hidden; /* Evita scroll horizontal */
    }

    /* Estilos del header con logo y botones */
    .header {
      display: flex; /* Usar flex para alinear logo y botones */
      justify-content: space-between; /* Separar elementos */
      align-items: center; /* Centrar verticalmente */
      background-color: #1e1e1e; /* Fondo del header */
      padding: 20px; /* Espaciado interno */
      box-shadow: 0 2px 5px rgba(0,0,0,0.5); /* Sombra */
    }

    .logo {
      font-size: 60px; /* Tamaño grande */
      font-weight: bold; /* Negrita */
      text-shadow: 0 0 10px #00e5ff; /* Sombra azul */
      animation: blink 2s infinite; /* Animación de parpadeo */
      cursor: pointer; /* Cursor pointer para indicar clic */
    }

    .center-buttons {
      display: flex; /* Flex para botones */
      gap: 10px; /* Espacio entre botones */
      justify-content: center; /* Centrar horizontalmente */
      flex: 1; /* Ocupa espacio restante */
      margin-left: 20px; /* Separación del logo */
    }

    /* Estilos de los botones del header y otras secciones */
    .header button, .herramienta button, .footer button {
      background-color: #121212; /* Fondo oscuro */
      color: #00e5ff; /* Texto azul */
      border-radius: 10px; /* Bordes redondeados */
      padding: 10px 15px; /* Espaciado interno */
      font-size: 14px; /* Tamaño de texto */
      cursor: pointer; /* Cursor pointer */
      transition: transform 0.2s, background-color 0.2s, color 0.2s; /* Animación suave */
    }

    /* Hover de los botones */
    .header button:hover, .herramienta button:hover, .footer button:hover {
      background-color: #00e5ff; /* Fondo azul al pasar mouse */
      color: #121212; /* Texto negro al pasar mouse */
      transform: scale(1.1); /* Pequeño zoom */
    }

    /* Animación de parpadeo del logo */
    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }

    /* Estilos del nav principal */
    nav {
      background-color: #000000; /* Fondo negro */
      padding: 60px 20px; /* Espaciado */
      text-align: center; /* Centrar contenido */
      border-bottom: 2px solid #009e8e; /* Línea inferior */
    }

    nav h1 {
      font-size: 48px; /* Tamaño grande */
      color: #009e8e; /* Texto verde-azulado */
      margin: 0; /* Sin margen */
    }

    nav p {
      font-size: 20px; /* Tamaño mediano */
      color: #66fff2; /* Texto azul claro */
      margin-top: 10px; /* Separación superior */
    }

    /* Contenido principal */
    .contenido {
      padding: 40px 20px; /* Espaciado interno */
      text-align: center; /* Centrar texto */
    }

    .contenido h2 {
      color: #009e8e; /* Títulos verde-azulados */
      font-size: 32px; /* Tamaño mediano */
      margin-bottom: 20px; /* Separación inferior */
    }

    .contenido p {
      color: #cccccc; /* Texto gris claro */
      max-width: 800px; /* Ancho máximo */
      margin: 0 auto 20px; /* Centrado y separación inferior */
      line-height: 1.6; /* Interlineado */
    }

    /* Botón principal de acción */
    .boton-inicio {
      background-color: #009e8e; /* Fondo verde-azulado */
      color: #000000; /* Texto negro */
      border: none; /* Sin borde */
      padding: 12px 25px; /* Espaciado */
      font-size: 16px; /* Tamaño texto */
      border-radius: 8px; /* Bordes redondeados */
      cursor: pointer; /* Cursor pointer */
      margin-top: 20px; /* Separación superior */
      transition: background-color 0.3s ease; /* Transición suave */
    }

    .boton-inicio:hover {
      background-color: #00776b; /* Cambio de color al pasar mouse */
    }
  </style>
</head>
<body>
  <div id="transition-overlay"></div> <!-- Capa para posibles transiciones -->

  <!-- Header con logo clickeable que regresa atrás -->
  <div class="header">
    <div class="logo" onclick="history.back()">MTF</div> <!-- Logo con acción volver atrás -->
    <div class="center-buttons">
      <button onclick="navigate('proyecto.html')">Proyecto Principal</button> <!-- Botón de proyecto -->
      <button onclick="navigate('ideas.html')">Ideas y Metas</button> <!-- Botón de ideas -->
      <button onclick="navigate('recomendaciones.html')">Recomendaciones</button> <!-- Botón de recomendaciones -->
      <button onclick="navigate('estrategia.html')">Estrategia MTF</button> <!-- Botón de estrategia -->
    </div>
  </div>

  <!-- Sección principal -->
  <nav>
    <h1>Meta Financiera</h1>
    <p>Tu aliado digital para una vida financiera organizada</p>
  </nav>

  <div class="contenido">
    <h2>Transforma tus finanzas personales</h2>
    <p><strong>Meta Financiera</strong> es una plataforma inteligente diseñada para ayudarte a administrar tus ingresos, gastos, deudas y metas financieras. Nuestro objetivo es brindarte las herramientas necesarias para tomar decisiones informadas y alcanzar tus objetivos económicos con confianza.</p>

    <p>Con nuestra interfaz intuitiva, puedes visualizar reportes, establecer presupuestos mensuales, recibir alertas de gastos y seguir el progreso hacia tus metas de ahorro. Ya seas estudiante, trabajador independiente o empresario, Meta Financiera se adapta a tu estilo de vida y necesidades.</p>

    <p>¡Empieza hoy y toma el control de tu futuro financiero!</p>

    <button class="boton-inicio" onclick="startNow()">Comenzar Ahora</button> <!-- Botón principal con acción JS -->
  </div>

  <!-- Funciones JavaScript -->
  <script>
    // Función de navegación para botones
    function navigate(url) {
      try {
        window.location.href = url; // Cambia la página
      } catch(e) {
        console.error("Error al navegar a la página:", e); // Evita bugs si hay error
      }
    }

    // Función para el botón principal de inicio
    function startNow() {
      try {
        window.location.href = 'proyecto.html'; // Redirige a proyecto principal
      } catch(e) {
        console.error("Error al iniciar:", e); // Prevención de errores
      }
    }
  </script>
</body>
</html>
