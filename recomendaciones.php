<!DOCTYPE html>
<html lang="es">
<head>
  <!-- Icono de la página -->
  <link rel="icon" href="/MTF/MTF.png" type="image/png"> <!-- Icono de la página -->
  <meta charset="UTF-8"> <!-- Para que se vean bien los acentos -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Para que se vea bien en móvil -->
  <title>Recomendaciones para Administrar tus Finanzas</title> <!-- Título de la pestaña -->

  <!-- Evitar cache para que al volver no pida recargar -->
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate"> <!-- No guardar cache -->
  <meta http-equiv="Pragma" content="no-cache"> <!-- Otro truco para cache -->
  <meta http-equiv="Expires" content="0"> <!-- Expira de inmediato -->

  <style>
    body {
      margin: 0; /* Quita margen del navegador */
      font-family: Arial, sans-serif; /* Letra fácil de leer */
      background-color: #121212; /* Fondo oscuro */
      color: #ffffff; /* Texto blanco */
      display: flex; /* Flexbox para organizar todo */
      flex-direction: column; /* De arriba hacia abajo */
      min-height: 100vh; /* Que ocupe toda la pantalla */
      background-image: url('background.jpg'); /* Imagen de fondo */
      background-size: cover; /* Que cubra todo el fondo */
      background-position: center; /* Centrar la imagen */
      overflow-x: hidden; /* Evitar scroll horizontal */
      animation: fadeInAnimation 0.8s ease-out forwards; /* Animación de aparecer */
      transition: opacity 0.5s ease-out, transform 0.5s ease-out; /* Transición suave */
    }

    @keyframes fadeInAnimation {
      to {
        opacity: 1; /* Aparece opaco */
        transform: translateY(0); /* Sin movimiento */
      }
    }

    header {
      background: #121212; /* Fondo del header */
      color: #333; /* Color texto */
      padding: 10px 0; /* Espacio arriba y abajo */
      text-align: center; /* Centrar texto */
    }

    .container {
      max-width: 800px; /* Ancho máximo del contenido */
      margin: 20px auto; /* Centrar en la página */
      padding: 20px; /* Espacio interno */
      background: #333; /* Fondo oscuro del contenido */
      border-radius: 8px; /* Bordes redondeados */
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Sombra suave */
    }

    img {
      max-width: 100%; /* Que no se salga del contenedor */
      height: auto; /* Mantener proporción */
      margin: 10px 0; /* Espacio arriba y abajo */
    }

    h1, h2 {
      color: #00e5ff; /* Color azul brillante */
    }

    ul {
      margin: 10px 0; /* Espacio arriba y abajo */
      padding-left: 20px; /* Sangría para listas */
    }

    li {
      margin-bottom: 10px; /* Espacio entre items */
    }

    .header {
      display: flex; /* Flexbox para los botones y logo */
      justify-content: space-between; /* Separar izquierda y derecha */
      align-items: center; /* Centrar verticalmente */
      background-color: #1e1e1e; /* Fondo del header */
      padding: 20px; /* Espacio interno */
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5); /* Sombra */
      position: relative; /* Para posicionar logo */
    }

    .center-buttons {
      display: flex; /* Flex para botones del centro */
      gap: 10px; /* Espacio entre botones */
      justify-content: center; /* Centrar botones */
      flex: 1; /* Ocupa todo el espacio posible */
      margin-left: 40px; /* Separación del logo */
    }

    .right-buttons {
      display: flex; /* Flex para botones de la derecha */
      gap: 10px; /* Espacio entre botones */
    }

    .header button {
      background-color: #121212; /* Fondo del botón */
      color: #00e5ff; /* Texto azul */
      border-radius: 10px; /* Bordes redondeados */
      padding: 10px 15px; /* Espacio dentro */
      font-size: 14px; /* Tamaño letra */
      cursor: pointer; /* Manito al pasar */
      transition: transform 0.2s, background-color 0.2s, color 0.2s; /* Efecto suave */
    }

    .header button:hover {
      background-color: #00e5ff; /* Fondo azul al pasar */
      color: #121212; /* Texto oscuro */
      transform: scale(1.1); /* Agranda un poco */
    }

    .logo {
      font-size: 60px; /* Grande el logo */
      font-weight: bold; /* Negrita */
      text-shadow: 0 0 10px #00e5ff; /* Sombra azul */
      animation: blink 2s infinite; /* Parpadeo */
      cursor: pointer; /* Manito al pasar */
      position: absolute; /* Posición absoluta */
      bottom: 10px; /* Abajo */
      left: 20px; /* Izquierda */
    }

    @keyframes blink {
      0%, 100% { opacity: 1; } /* Total visible */
      50% { opacity: 0.5; } /* Medio transparente */
    }

    /* TRANSICIÓN CREATIVA: círculo expansivo */
    #transition-overlay {
      position: fixed; /* Fijo en pantalla */
      top: 50%; /* Centrado vertical */
      left: 50%; /* Centrado horizontal */
      width: 100px; /* Tamaño inicial */
      height: 100px; /* Tamaño inicial */
      background-color: #00e5ff; /* Color azul */
      border-radius: 50%; /* Redondo */
      transform: translate(-50%, -50%) scale(0); /* Escondido */
      z-index: 9999; /* Encima de todo */
      pointer-events: none; /* No molesta */
    }

    #transition-overlay.animate {
      animation: expandCircle 1s forwards; /* Animación de expandir */
    }

    @keyframes expandCircle {
      0% { transform: translate(-50%, -50%) scale(0); opacity: 1; } /* Comienza pequeño */
      80% { transform: translate(-50%, -50%) scale(20); opacity: 1; } /* Crece mucho */
      100% { transform: translate(-50%, -50%) scale(50); opacity: 0; } /* Desaparece */
    }
  </style>
</head>
<body>

  <!-- OVERLAY DE TRANSICIÓN -->
  <div id="transition-overlay"></div> <!-- Círculo que hace animación al cambiar página -->

  <div class="header">
    <div class="center-buttons">
      <button onclick="navigate('ideas.html')">Ideas y Metas</button> <!-- Botón centro 1 -->
      <button onclick="navigate('recomendaciones.html')">Recomendaciones</button> <!-- Botón centro 2 -->
      <button onclick="navigate('estrategia.html')">Estrategia MTF</button> <!-- Botón centro 3 -->
    </div>
    <div class="logo" onclick="navigate('bienvenida.php')">MTF</div> <!-- Logo clickeable -->
  </div>

  <header>
    <h1>Recomendaciones para Administrar tus Finanzas</h1> <!-- Título principal -->
  </header>

  <div class="container">
    <h2>Introducción</h2>
    <p>Administrar tus finanzas personales es una habilidad esencial para garantizar estabilidad económica y alcanzar tus metas financieras. A continuación, te presentamos una guía detallada con recomendaciones prácticas para mejorar tu gestión financiera.</p>

    <h2>1. Establece un Presupuesto</h2>
    <p>El primer paso para administrar tus finanzas es crear un presupuesto. Esto te permitirá tener una visión clara de tus ingresos y gastos.</p>
    <ul>
      <li>Haz una lista de todos tus ingresos mensuales.</li>
      <li>Registra todos tus gastos, incluyendo los fijos (alquiler, servicios) y los variables (entretenimiento, compras).</li>
      <li>Utiliza herramientas como hojas de cálculo o aplicaciones móviles para facilitar el seguimiento.</li>
    </ul>

    <h2>2. Ahorra Regularmente</h2>
    <p>El ahorro es fundamental para enfrentar imprevistos y alcanzar objetivos a largo plazo.</p>
    <ul>
      <li>Establece un porcentaje fijo de tus ingresos para ahorrar cada mes.</li>
      <li>Abre una cuenta de ahorros separada para evitar gastar ese dinero.</li>
      <li>Considera automatizar tus ahorros para garantizar consistencia.</li>
    </ul>

    <h2>3. Reduce Gastos Innecesarios</h2>
    <p>Identifica áreas donde puedes reducir gastos para liberar más dinero para tus prioridades.</p>
    <ul>
      <li>Evita compras impulsivas y prioriza lo esencial.</li>
      <li>Busca alternativas más económicas para tus servicios o productos habituales.</li>
      <li>Revisa tus suscripciones y cancela las que no utilices.</li>
    </ul>

    <h2>4. Invierte Inteligentemente</h2>
    <p>Invertir es una excelente manera de hacer crecer tu dinero a largo plazo.</p>
    <ul>
      <li>Infórmate sobre las diferentes opciones de inversión disponibles.</li>
      <li>Consulta con un asesor financiero si es necesario.</li>
      <li>Diversifica tus inversiones para minimizar riesgos.</li>
    </ul>

    <h2>5. Mantén un Fondo de Emergencia</h2>
    <p>Un fondo de emergencia te ayudará a enfrentar situaciones inesperadas sin afectar tu estabilidad financiera.</p>
    <ul>
      <li>Ahorrar al menos 3 a 6 meses de tus gastos básicos.</li>
      <li>Guarda este dinero en una cuenta de fácil acceso.</li>
    </ul>

    <h2>Conclusión</h2>
    <p>Administrar tus finanzas requiere disciplina y planificación, pero los beneficios a largo plazo valen la pena. Sigue estas recomendaciones y estarás en camino hacia una vida financiera más saludable y estable.</p>
  </div>

  <script>
    // Función para navegar con animación de círculo
    function navigate(url) {
      const overlay = document.getElementById('transition-overlay'); // Selecciona el círculo
      overlay.classList.add('animate'); // Agrega clase de animación
      overlay.style.pointerEvents = 'auto'; // Para que se vea
      setTimeout(() => {
        window.location.href = url; // Cambia de página después de 1 segundo
      }, 1000);
    }

    // Evitar que al volver con "atrás" haya que recargar
    window.addEventListener('pageshow', function(event) {
      if (event.persisted) { // Si viene de cache
        window.location.reload(); // Recarga automáticamente
      }
    });
  </script>
</body>
</html>
