<!DOCTYPE html> <!-- Indica que este es un documento HTML5 -->
<html lang="es"> <!-- Idioma principal de la página: español -->
<head>
  <link rel="icon" href="/mtf/MTF.png" type="image/png"> <!-- Icono de la página -->
  <meta charset="UTF-8" /> <!-- Codificación de caracteres -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/> <!-- Hace la página responsive -->
  <title>Guía de Estrategia Financiera</title> <!-- Título que aparece en la pestaña -->
  <style>
    body {
      margin: 0; /* Quita el margen por defecto */
      font-family: Arial, sans-serif; /* Fuente de la página */
      background-color: #121212; /* Fondo oscuro */
      color: #ffffff; /* Texto blanco */
      display: flex; /* Flex para ordenar elementos */
      flex-direction: column; /* Columna vertical */
      min-height: 100vh; /* Altura mínima toda la ventana */
      background-image: url('background.jpg'); /* Imagen de fondo */
      background-size: cover; /* Ajusta imagen al tamaño */
      background-position: center; /* Centra la imagen */
      overflow-x: hidden; /* Evita scroll horizontal */
    }

    .header {
      display: flex; /* Flex para los botones y logo */
      justify-content: space-between; /* Espacio entre los elementos */
      align-items: center; /* Alinea verticalmente */
      background-color: #1e1e1e; /* Fondo del header */
      padding: 20px; /* Espaciado interno */
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5); /* Sombra debajo del header */
    }

    .logo {
      font-size: 60px; /* Tamaño del logo */
      font-weight: bold; /* Negrita */
      text-shadow: 0 0 10px #00e5ff; /* Sombra azul */
      animation: blink 2s infinite; /* Animación de parpadeo */
      cursor: pointer; /* Cambia el cursor al pasar por encima */
    }

    .center-buttons {
      display: flex; /* Flex para botones del centro */
      gap: 10px; /* Espacio entre botones */
      justify-content: center; /* Centra los botones */
      flex: 1; /* Ocupa espacio disponible */
      margin-left: 20px; /* Margen izquierdo */
    }

    .right-buttons {
      display: flex; /* Flex para botones de la derecha */
      gap: 10px; /* Espacio entre ellos */
    }

    .header button, .herramienta button, .footer button {
      background-color: #121212; /* Fondo oscuro de botones */
      color: #00e5ff; /* Texto azul */
      border-radius: 10px; /* Bordes redondeados */
      padding: 10px 15px; /* Espaciado interno */
      font-size: 14px; /* Tamaño de letra */
      cursor: pointer; /* Cursor pointer */
      transition: transform 0.2s, background-color 0.2s, color 0.2s; /* Transición suave */
    }

    .header button:hover, .herramienta button:hover, .footer button:hover {
      background-color: #00e5ff; /* Cambia fondo al pasar mouse */
      color: #121212; /* Cambia color del texto */
      transform: scale(1.1); /* Agranda un poco */
    }

    @keyframes blink {
      0%, 100% { opacity: 1; } /* Total visible */
      50% { opacity: 0.5; } /* Semitransparente en medio */
    }

    h1, h2 {
      color: #00f0ff; /* Color azul brillante */
      text-align: center; /* Centrado */
    }

    .section {
      background-color: #001f26; /* Fondo secciones */
      padding: 20px; /* Espaciado interno */
      border-radius: 10px; /* Bordes redondeados */
      margin: 20px auto; /* Separación entre secciones */
      max-width: 800px; /* Ancho máximo */
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); /* Sombra ligera */
    }

    .section h2 {
      border-bottom: 1px solid #00f0ff; /* Línea debajo del título */
      padding-bottom: 5px; /* Espaciado debajo */
      margin-bottom: 10px; /* Margen debajo del título */
    }

    a {
      color: #00f0ff; /* Color enlaces */
      text-decoration: underline; /* Subrayado */
    }

    .herramienta {
      text-align: center; /* Centra el botón */
      margin: 20px auto; /* Margen superior e inferior */
    }

    .footer {
      display: flex; /* Flex para botones de footer */
      justify-content: center; /* Centrado */
      gap: 10px; /* Espacio entre botones */
      margin-top: 20px; /* Margen superior */
    }

    #transition-overlay {
      position: fixed; /* Fijo en pantalla */
      top: 50%; /* Centrado vertical */
      left: 50%; /* Centrado horizontal */
      width: 100px; /* Tamaño inicial */
      height: 100px; /* Tamaño inicial */
      background-color: #00e5ff; /* Color azul */
      border-radius: 50%; /* Circular */
      transform: translate(-50%, -50%) scale(0); /* Centrado y escala 0 */
      z-index: 9999; /* Por encima de todo */
      pointer-events: none; /* No bloquea clicks */
    }

    #transition-overlay.animate {
      animation: expandCircle 1s forwards; /* Animación expandir */
    }

    @keyframes expandCircle {
      0% { transform: translate(-50%, -50%) scale(0); opacity: 1; }
      80% { transform: translate(-50%, -50%) scale(20); opacity: 1; }
      100% { transform: translate(-50%, -50%) scale(50); opacity: 0; }
    }
  </style>
</head>
<body>

  <div id="transition-overlay"></div> <!-- Círculo que se expande al cambiar de página -->

  <div class="header">
    <div class="logo" onclick="navigate('bienvenido2.php')">MTF</div> <!-- Logo clickeable -->
    <div class="center-buttons">
      <button onclick="navigate('ideas.html')">Ideas y Metas</button> <!-- Botón de ideas -->
      <button onclick="navigate('recomendaciones.html')">Recomendaciones</button> <!-- Botón recomendaciones -->
    </div>
  </div>

  <h1> Estrategia de Meta Financiera</h1> <!-- Título principal -->

  <!-- Secciones de contenido -->
  <div class="section">
    <h2>¿Como funciona la Estrategia de Meta Financiera?</h2>
    <p>
      Es un método integral para <strong>tomar el control de tus finanzas</strong> mediante la planificación, registro y seguimiento de tus actividades económicas a lo largo del tiempo. Esta estrategia te ayuda a identificar oportunidades de ahorro, realizar inversiones inteligentes y alcanzar metas personales o familiares.
    </p>
  </div>

  <div class="section">
    <h2>1. Monitoreo de Finanzas</h2>
    <p>
      Mantener un registro detallado de cada movimiento financiero (ingresos y gastos) te permite <strong>ver patrones de comportamiento</strong>, evitar fugas de dinero y tomar decisiones más informadas. La herramienta muestra tus movimientos recientes junto con gráficos que facilitan la visualización.
    </p>
  </div>

  <div class="section">
    <h2>2. Administración del Dinero</h2>
    <p>
      Al organizar tus finanzas en categorías como <strong>movimientos, inversiones, metas y ahorros</strong>, puedes administrar cada área con mayor eficacia. Estableces prioridades y distribuyes tu capital de forma equilibrada, lo que es clave para una salud financiera sostenible.
    </p>
  </div>

  <div class="section">
    <h2>3. Ahorro Planificado</h2>
    <p>
      Ahorrar no se trata solo de guardar lo que sobra, sino de <strong>asignar una parte de tus ingresos para objetivos futuros</strong>. Esta plataforma permite registrar tus ahorros y ver cómo progresan en el tiempo. Ahorrar te prepara para emergencias y te acerca a tus sueños.
    </p>
  </div>

  <div class="section">
    <h2>4. Inversión Estratégica</h2>
    <p>
      Registrar tus inversiones te ayuda a hacer seguimiento de tu dinero en movimiento. Saber cuánto has invertido, dónde y qué retorno esperas, te da <strong>mayor control sobre tu crecimiento financiero</strong>. Todo queda organizado para futuras evaluaciones.
    </p>
  </div>

  <div class="section">
    <h2>5. Establecimiento de Metas</h2>
    <p>
      Las metas financieras te dan dirección y motivación. Puedes establecer objetivos como comprar una casa, pagar estudios o realizar un viaje. La herramienta te permite <strong>ver tu progreso hacia cada meta</strong> y ajustar tu presupuesto para alcanzarlas más rápido.
    </p>
  </div>

  <div class="section">
    <h2>¿Cómo te ayuda esta plataforma?</h2>
    <p>
      Con esta plataforma puedes llevar un <strong>control visual y práctico</strong> de tus finanzas. Te da estructura, claridad y motivación para actuar. Puedes volver a la app principal desde <a href="bienvenida.php">aquí</a>.
    </p>
  </div>

  <div class="herramienta">
    <button onclick="navigate('estrategia.php')">Utilizar herramienta</button> <!-- Botón de herramienta -->
  </div>

  <script>
    function navigate(url) { // Función para cambiar de página con animación
      const overlay = document.getElementById('transition-overlay'); // Selecciona el círculo
      overlay.classList.add('animate'); // Agrega clase para animar
      overlay.style.pointerEvents = 'auto'; // Permite que se muestre sobre todo
      setTimeout(() => {
        window.location.href = url; // Cambia de página después de 1 segundo
      }, 1000);
    }

    // Evita que al usar el botón atrás del navegador la página no se ejecute correctamente
    window.addEventListener('pageshow', function(event) {
      if (event.persisted) { // Si viene del cache
        const overlay = document.getElementById('transition-overlay'); // Selecciona círculo
        overlay.classList.remove('animate'); // Reinicia animación
      }
    });
  </script>

</body>
</html>
