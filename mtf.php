<?php
session_start(); // Inicia la sesión para poder guardar info del usuario

// Conexión a la base de datos mtf
$servername = "localhost"; // Servidor MySQL
$username   = "root";      // Usuario MySQL
$password   = "";          // Contraseña MySQL
$dbname     = "mtf";       // Nombre de la base de datos

$conn = new mysqli($servername, $username, $password, $dbname); // Crea conexión

// Verificar conexión
if ($conn->connect_error) { // Si hay error
    die("Error de conexión: " . $conn->connect_error); // Muestra error
}

$error = ""; // Variable para guardar errores

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = trim($_POST["nombre_de_usuario"]); // Limpiar espacios
    $contraseña     = trim($_POST["contraseña"]);       // Limpiar espacios

    // Consulta preparada para evitar inyección SQL
    $sql = "SELECT id, nombre_de_usuario, fondos FROM usuarios WHERE nombre_de_usuario = ? AND contraseña = ?";
    $stmt = $conn->prepare($sql); // Preparar la consulta
    $stmt->bind_param("ss", $nombre_usuario, $contraseña); // Vincular parámetros
    $stmt->execute(); // Ejecutar consulta
    $result = $stmt->get_result(); // Obtener resultado

    if ($result->num_rows === 1) { // Si encuentra un usuario
        $usuario = $result->fetch_assoc(); // Guardar datos en array

        // Guardar datos esenciales en la sesión
        $_SESSION["usuario"] = [
            "id" => $usuario["id"],
            "nombre_de_usuario" => $usuario["nombre_de_usuario"],
            "fondos" => $usuario["fondos"]
        ];

        // Redirige al intermediario
        header("Location: usuario.php"); 
        exit(); // Termina script después de redirigir
    } else {
        $error = "Usuario o contraseña incorrectos."; // Mensaje de error
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8"> <!-- Codificación -->
  <title>MTF - Iniciar Sesión</title> <!-- Título -->
  <link rel="icon" href="/mtf/MTF.png" type="image/png"> <!-- Icono -->
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsive -->
  <style>
    body {
      margin:0; 
      font-family: Arial, sans-serif; 
      background: linear-gradient(135deg,#000010,#001f1f,#000010); 
      height:100vh; 
      display:flex; 
      align-items:center; 
      justify-content:center; 
      color:white;
    }
    .container {
      background: rgba(255,255,255,0.05); 
      padding:30px; 
      border-radius:12px; 
      box-shadow:0 0 15px rgba(0,255,255,0.2); 
      width:320px; 
      text-align:center;
    }
    h2 {
      color:#00e5ff; 
      margin-bottom:20px;
    }
    label {
      display:block; 
      margin-top:15px; 
      font-weight:bold; 
      text-align:left;
    }
    input {
      width:100%; 
      padding:10px; 
      margin-top:5px; 
      border:none; 
      border-radius:8px; 
      background:#1c2333; 
      color:#00e5ff; 
      font-size:16px;
    }
    button {
      width:100%; 
      padding:12px; 
      margin-top:20px; 
      border:none; 
      border-radius:8px; 
      background-color:#00e5ff; 
      color:#000; 
      font-weight:bold; 
      font-size:16px; 
      cursor:pointer; 
      transition: background-color .2s, transform .2s;
    }
    button:hover {
      background-color:#00bcd4; 
      transform: scale(1.02);
    }
    .error {
      margin-top:15px; 
      color:#ff4c4c; 
      font-weight:bold;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Iniciar Sesión</h2>
    <form method="POST" action="">
      <label>Nombre de usuario:</label>
      <input type="text" name="nombre_de_usuario" required>
      <label>Contraseña:</label>
      <input type="password" name="contraseña" required>
      <button type="submit">Ingresar</button>
      <button type="button" onclick="window.location.href='bienvenida.php'">Regresar</button>
    </form>
    <?php if (!empty($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
  </div>

  <script>
    // Evita que al usar el botón atrás del navegador la página se vea desactualizada
    window.addEventListener('pageshow', function(event) {
      if (event.persisted) {
        window.location.reload(); // Recarga automáticamente desde el cache
      }
    });
  </script>
</body>
</html>
