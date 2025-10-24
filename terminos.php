<?php
session_start(); // Arranca la sesión

// ===== Evitar bug de regresar sin recargar =====
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No guardar cache HTTP 1.0
header("Expires: 0"); // Expira inmediatamente
?>
<!DOCTYPE html>
<html lang="es"> <!-- Inicio HTML -->
<head> <!-- Inicio head -->
    <meta charset="UTF-8"> <!-- Codificación -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Responsivo -->
    <title>Política de Privacidad - MTF</title> <!-- Título pestaña -->

    <style>
        body {
            margin: 0; /* Sin margen */
            font-family: Arial, sans-serif; /* Fuente */
            background-color: #121212; /* Fondo oscuro */
            color: #ffffff; /* Texto blanco */
            display: flex; /* Flexbox */
            flex-direction: column; /* Columnas verticales */
            min-height: 100vh; /* Altura mínima */
        }

        /* LOGO CENTRADO */
        .logo-container {
            text-align: center; /* Centrar logo */
            padding-top: 30px; /* Espacio arriba */
            margin-bottom: 10px; /* Margen inferior */
        }

        .logo-container h1 {
            font-size: 60px; /* Tamaño logo */
            font-weight: bold; /* Negrita */
            color: #00e5ff; /* Azul MTF */
            text-shadow: 0 0 12px #00e5ff; /* Brillo */
            letter-spacing: 2px; /* Espacio letras */
            animation: blink 2.2s infinite; /* Animación parpadeo */
        }

        @keyframes blink {
            0%, 100% { opacity: 1; } /* Total visible */
            50% { opacity: 0.6; } /* Medio transparente */
        }

        /* CONTENEDOR DE TEXTO */
        .content-box {
            width: 85%; /* Ancho contenedor */
            max-width: 900px; /* Máximo ancho */
            background-color: #1e1e1e; /* Fondo caja */
            margin: 20px auto 40px auto; /* Centrado y margen */
            padding: 30px 35px; /* Espacio interno */
            border-radius: 12px; /* Bordes redondeados */
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.4); /* Sombra azul */
            line-height: 1.5; /* Altura línea */
            text-align: justify; /* Texto justificado */
            border: 1px solid #00e5ff50; /* Borde semitransparente */
        }

        h2 {
            text-align: center; /* Centrar subtítulo */
            margin-top: 0; /* Sin margen arriba */
            color: #00e5ff; /* Azul MTF */
            text-shadow: 0 0 8px #00e5ff; /* Brillo */
        }

        ul li {
            margin-bottom: 6px; /* Separación entre items */
        }

        .email {
            font-weight: bold; /* Negrita */
            color: #00e5ff; /* Azul MTF */
            text-shadow: 0 0 6px #00e5ff; /* Brillo */
        }
    </style>
</head>
<body>

    <div class="logo-container"> <!-- Contenedor logo -->
        <h1>MTF</h1> <!-- Logo MTF -->
    </div>

    <div class="content-box"> <!-- Contenedor política -->
        <h2>Política de Privacidad de MTF (Meta Financiera)</h2>
        <p><strong>Fecha de entrada en vigor: 23 de octubre de 2025</strong></p>

        <p>
            En MTF (Meta Financiera) nos comprometemos a proteger la privacidad y seguridad de los datos personales de todos nuestros usuarios. Esta Política de Privacidad explica cómo recopilamos, usamos, almacenamos y protegemos la información que nos proporcionas al utilizar nuestro sitio web.
        </p>

        <p><strong>1. Información que recopilamos</strong></p>
        <p>Al registrarte o usar nuestros servicios, podemos recopilar los siguientes datos personales:</p>
        <ul>
            <li>Nombre</li>
            <li>Nombre de usuario y contraseña</li>
            <li>Cantidad de fondos o saldo financiero (para ayudarte a monitorear tus ingresos y gastos)</li>
            <li>Datos técnicos básicos (por ejemplo: IP, navegador, fecha y hora de acceso)</li>
        </ul>

        <p><strong>2. Finalidad del tratamiento de datos</strong></p>
        <p>Utilizamos tu información para los siguientes fines:</p>
        <ul>
            <li>Crear y administrar tu cuenta en MTF.</li>
            <li>Permitir el acceso seguro al sistema mediante tu usuario y contraseña.</li>
            <li>Mostrar y registrar tus fondos, ingresos y gastos de forma privada y educativa.</li>
            <li>Mantener la seguridad y funcionamiento del sitio web.</li>
            <li>Mejorar la experiencia del usuario y el rendimiento de la plataforma.</li>
            <li>Cumplir con obligaciones legales si es requerido.</li>
        </ul>

        <p><strong>3. Tratamiento de datos de menores de edad</strong></p>
        <p>
            MTF está disponible para todo público, incluyendo menores de edad, con fines educativos. Recomendamos que padres o tutores supervisen su uso. No solicitamos información sensible. Si se desea eliminar datos de un menor, puede solicitarse vía correo a <span class="email">metafinanciera06@gmail.com</span>.
        </p>

        <p><strong>4. Conservación de los datos</strong></p>
        <p>
            Mantendremos tus datos personales solo durante el tiempo necesario o hasta que solicites la eliminación de tu cuenta. Una vez eliminada, la información será borrada de forma segura.
        </p>

        <p><strong>5. Seguridad de la información</strong></p>
        <p>Aplicamos medidas como:</p>
        <ul>
            <li>Cifrado de contraseñas (no almacenamos en texto plano).</li>
            <li>Conexiones seguras mediante HTTPS/TLS.</li>
            <li>Control de accesos y monitoreo.</li>
            <li>Protección frente a intentos de acceso no autorizado.</li>
        </ul>

        <p><strong>6. Compartición de datos</strong></p>
        <p>Solo compartimos datos cuando:</p>
        <ul>
            <li>Sea necesario con proveedores técnicos (bajo acuerdos de seguridad).</li>
            <li>Se solicite por ley o autoridades competentes.</li>
        </ul>

        <p><strong>7. Derechos de los usuarios</strong></p>
        <p>Puedes solicitar en cualquier momento:</p>
        <ul>
            <li>Acceso, corrección o eliminación de tus datos.</li>
            <li>Limitar u oponerte al tratamiento.</li>
        </ul>
        <p>Solicitud vía correo: <span class="email">metafinanciera06@gmail.com</span></p>

        <p><strong>8. Responsabilidad del usuario</strong></p>
        <ul>
            <li>Mantener tu contraseña confidencial.</li>
            <li>No compartir tu cuenta.</li>
            <li>Notificarnos si sospechas de un acceso indebido.</li>
        </ul>

        <p><strong>9. Uso de cookies</strong></p>
        <p>Usamos cookies para:</p>
        <ul>
            <li>Mantener tu sesión iniciada.</li>
            <li>Recordar preferencias.</li>
            <li>Estadísticas de uso.</li>
        </ul>

        <p><strong>10. Cambios en esta política</strong></p>
        <p>
            Podemos actualizar esta Política. Si los cambios son importantes, se informará en el sitio o por correo.
        </p>

        <p><strong>11. Contacto</strong></p>
        <p class="email">📧 metafinanciera06@gmail.com</p>
    </div>

</body>
</html>
