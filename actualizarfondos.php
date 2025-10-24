<?php
session_start(); // Arranca la sesión

// ===== Evitar bug de regresar sin recargar =====
header("Cache-Control: no-cache, no-store, must-revalidate"); // No guardar cache
header("Pragma: no-cache"); // No guardar cache en HTTP 1.0
header("Expires: 0"); // Expira inmediatamente

// Verificar que el usuario inició sesión
if (!isset($_SESSION["usuario"]) || !isset($_SESSION["usuario"]["id"])) { // Si no hay sesión
    header("Location: mtf.php"); // Ir al login
    exit(); // Salir del script
}

// Guardar datos del usuario
$id_usuario = intval($_SESSION["usuario"]["id"]); // ID como número
$nombre_usuario = $_SESSION["usuario"]["nombre_de_usuario"] ?? 'Usuario'; // Nombre
$fondos_actuales = $_SESSION["usuario"]["fondos"] ?? 0; // Fondos desde sesión
$fondos_actuales = floatval(str_replace(",", ".", $fondos_actuales)); // Convertir a float

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "mtf"); // Conectar a BD
if ($conn->connect_errno) { // Si hay error
    die("Error de conexión: " . $conn->connect_error); // Mostrar error
}
$conn->set_charset("utf8mb4"); // Poner charset

$mensaje = null; // Mensaje para mostrar al usuario

// ===== Procesar formulario =====
if ($_SERVER["REQUEST_METHOD"] === "POST") { // Si enviaron datos
    if (!isset($_POST['fondos']) || $_POST['fondos'] === "") { // Si está vacío
        $mensaje = " Ingrese un valor válido."; // Mensaje error
    } else {
        $valor_raw = str_replace(",", ".", $_POST['fondos']); // Cambiar coma por punto
        if (!is_numeric($valor_raw)) { // Si no es número
            $mensaje = " El valor ingresado no es válido."; // Error
        } else {
            $nuevo_fondo = round(floatval($valor_raw), 2); // Convertir y redondear

            $sql = "UPDATE usuarios SET fondos = ? WHERE id = ?"; // SQL update
            $stmt = $conn->prepare($sql); // Preparar query
            $stmt->bind_param("di", $nuevo_fondo, $id_usuario); // Poner parámetros

            if ($stmt->execute()) { // Si se ejecuta bien
                $_SESSION["usuario"]["fondos"] = $nuevo_fondo; // Actualizar sesión
                $fondos_actuales = $nuevo_fondo; // Actualizar variable
                $mensaje = " Fondos actualizados correctamente."; // Mensaje éxito
            } else {
                $mensaje = " Error al actualizar: " . $stmt->error; // Mensaje error DB
            }

            $stmt->close(); // Cerrar statement
        }
    }
}

$conn->close(); // Cerrar conexión
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"> <!-- Letra acentos -->
<title>Actualizar Fondos - MTF</title> <!-- Título pestaña -->
<link rel="icon" href="/mtf/MTF.png" type="imagen/png"> <!-- Icono -->
<style>
body {
    margin: 0; /* Quitar margen */
    font-family: Arial, sans-serif; /* Letra normal */
    background: linear-gradient(135deg, #000010, #001f1f, #000010); /* Fondo bonito */
    background-size: 400% 400%; /* Tamaño fondo */
    animation: fondoAnimado 20s ease infinite; /* Animación fondo */
    color: white; /* Texto blanco */
    display: flex; /* Flex centrar */
    justify-content: center; /* Centrar horizontal */
    align-items: center; /* Centrar vertical */
    min-height: 100vh; /* Todo el alto */
}
@keyframes fondoAnimado {
    0% { background-position: 0% 50%; } /* Inicio */
    50% { background-position: 100% 50%; } /* Medio */
    100% { background-position: 0% 50%; } /* Final */
}
.card {
    background: rgba(0,0,0,0.5); /* Fondo transparente */
    padding: 25px; /* Espacio dentro */
    border-radius: 12px; /* Bordes redondos */
    box-shadow: 0 8px 25px rgba(0,255,255,0.2); /* Sombra */
    width: 90%; /* Ancho */
    max-width: 500px; /* Máximo ancho */
    text-align: center; /* Centrar texto */
}
h2 { 
    color: #00ffff; /* Azul */
    margin-bottom: 15px; /* Separación abajo */
}
.fondos { 
    font-size: 20px; /* Tamaño letra */
    margin: 15px 0; /* Margen arriba y abajo */
    color: #00ffff; /* Azul */
}
input { 
    width: 80%; /* Ancho input */
    padding: 10px; /* Espacio dentro */
    border-radius: 8px; /* Bordes redondos */
    border: 2px solid #00ffff; /* Borde azul */
    background: #000; /* Fondo negro */
    color: #00ffff; /* Texto azul */
    font-size: 16px; /* Tamaño letra */
    text-align: center; /* Centrar texto */
}
.btn { 
    margin-top: 15px; /* Margen arriba */
    padding: 10px 25px; /* Espacio dentro */
    border: 2px solid #00ffff; /* Borde azul */
    border-radius: 20px; /* Bordes redondos */
    background: transparent; /* Fondo transparente */
    color: #00ffff; /* Texto azul */
    font-weight: bold; /* Negrita */
    cursor: pointer; /* Mano al pasar */
    transition: 0.3s; /* Animación */
}
.btn:hover { 
    background: #00ffff; /* Fondo al pasar */
    color: #000; /* Texto negro */
}
.mensaje { 
    margin-top: 12px; /* Margen */
    font-size: 16px; /* Tamaño letra */
    color: #ffcc66; /* Amarillo */
}
</style>
</head>
<body>
<div class="card"> <!-- Tarjeta -->
<h2>Actualizar Fondos — <?php echo htmlspecialchars($nombre_usuario); ?></h2> <!-- Nombre usuario -->
<div class="fondos">
Fondos actuales: <?php echo number_format($fondos_actuales, 2, ',', '.'); ?> COP <!-- Fondos -->
</div>
<form method="POST"> <!-- Formulario -->
<input type="number" step="0.01" name="fondos" placeholder="Nuevo valor de fondos" required> <!-- Input fondos -->
<br>
<button type="submit" class="btn">Guardar cambios</button> <!-- Botón guardar -->
<button type="button" class="btn" onclick="window.location.href='bienvenido2.php'">Volver</button> <!-- Botón volver sin bug -->
</form>
<div class="mensaje"><?php echo $mensaje ?? ""; ?></div> <!-- Mensaje -->
</div>
</body>
</html>
