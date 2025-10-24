<?php
// inicio de sesión
session_start();

// evitar bug al regresar con botón atrás
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache"); 
header("Expires: 0"); 

// revisar si hay sesión, si no manda al login
if (!isset($_SESSION["usuario"])) {
    header("Location: mtf.php"); 
    exit(); 
}

// obtener nombre de usuario
if (is_array($_SESSION["usuario"]) && isset($_SESSION["usuario"]["nombre_de_usuario"])) {
    $nombreUsuario = $_SESSION["usuario"]["nombre_de_usuario"]; 
} else {
    $nombreUsuario = $_SESSION["usuario"]; 
}

// función para pasar string a número decimal
function parse_number_to_float($value) {
    if ($value === null || $value === '') return 0.0; 
    if (is_numeric($value)) return floatval($value); 
    $s = str_replace(' ', '', (string)$value); 
    $hasDot = strpos($s, '.') !== false; 
    $hasComma = strpos($s, ',') !== false; 

    if ($hasDot && $hasComma) { 
        $s = str_replace('.', '', $s); 
        $s = str_replace(',', '.', $s); 
        return floatval($s); 
    }
    if ($hasComma && !$hasDot) { 
        $s = str_replace(',', '.', $s); 
        return floatval($s); 
    }
    if ($hasDot && substr_count($s, '.') > 1) { 
        $s = str_replace('.', '', $s); 
        return floatval($s); 
    }
    $clean = preg_replace('/[^\d\.\-]/', '', $s); 
    return $clean === '' || $clean === '-' ? 0.0 : floatval($clean);
}

// conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "mtf"); 
if ($conexion->connect_error) die("Error de conexión: " . $conexion->connect_error); 
$conexion->set_charset("utf8mb4"); 
$fondos = 0; 
$stmt = $conexion->prepare("SELECT fondos FROM usuarios WHERE nombre_de_usuario = ?"); 
if ($stmt) {
    $stmt->bind_param("s", $nombreUsuario); 
    $stmt->execute(); 
    $stmt->bind_result($fondosRaw); 
    if ($stmt->fetch()) {
        $fondos = parse_number_to_float($fondosRaw); 
        if (is_array($_SESSION["usuario"])) $_SESSION["usuario"]["fondos"] = $fondos; 
    }
    $stmt->close(); 
}
$conexion->close(); 

// manejar logout
$logoutMessage = false;
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"])) {
    session_unset(); 
    session_destroy(); 
    $logoutMessage = true; 
}

// limpiar historial del chatbot
if (isset($_GET['clear_history']) && $_GET['clear_history'] == '1') {
    unset($_SESSION['chat_history']); 
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?')); 
    exit; 
}

// inicializar historial
if (!isset($_SESSION['chat_history'])) $_SESSION['chat_history'] = []; 

// función para normalizar texto
function normalize_text($text) {
    $text = strtolower(trim($text)); 
    $unwanted_array = ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']; 
    return strtr($text, $unwanted_array); 
}

// función principal del chatbot
function chatbot_response($input) {
    $input = normalize_text($input); 

    if (preg_match('/(\d{3,9})\s*(mil|pesos|$)?/i', $input, $monto_match)) {
        $monto = (int) str_replace(',', '', $monto_match[1]); 
        $dias = 7; 
        if (preg_match('/(\d+)\s*(dia|días|dias)/i', $input, $dias_match)) {
            $dias = (int)$dias_match[1]; 
        } elseif (strpos($input, 'semana') !== false) { $dias = 7; }
        elseif (strpos($input, 'quincena') !== false) { $dias = 15; }
        elseif (strpos($input, 'mes') !== false) { $dias = 30; }

        $por_dia = round($monto / $dias); 
        $ahorro = round($monto * 0.15); 
        $gasto_diario = round(($monto - $ahorro) / $dias); 

        $respuestas = [
            "Con $" . number_format($monto) . " para $dias días, puedes gastar unos $" . number_format($por_dia) . " por día.",
            "Tienes $" . number_format($monto) . " para $dias días. Ahorra $" . number_format($ahorro) . " y usa $" . number_format($gasto_diario) . " diarios.",
            "Si administras $" . number_format($monto) . " por $dias días, reserva 15% para ahorro y reparte el resto equitativamente.",
            "Plan sugerido: ahorro $" . number_format($ahorro) . ", gasto diario $" . number_format($gasto_diario) . ".",
            "Puedes dividirlo así: $" . number_format($ahorro) . " ahorro, $" . number_format($monto - $ahorro) . " para gastos diarios."
        ];

        return $respuestas[array_rand($respuestas)]; 
    }

    $responses = [
        'hola'=>["¡Hola! ¿En qué puedo ayudarte hoy con tus finanzas?","¡Buenas! ¿Quieres hablar sobre tu dinero o tus gastos?"],
        'adios'=>["¡Hasta luego! Cuida tu dinero y tus metas financieras.","¡Nos vemos pronto!"],
        'ahorro'=>["Ahorrar es el primer paso para tener estabilidad financiera.","Guarda al menos el 10% de tus ingresos cada mes."],
        'gastos'=>["Anota todos tus gastos, incluso los pequeños.","Divide tus gastos en fijos, variables y de ocio."],
        'presupuesto'=>["Un presupuesto es tu mapa financiero.","Organiza tu dinero en categorías."],
        'deuda'=>["Prioriza pagar las deudas con mayor interés.","Evita usar crédito para gastos no esenciales."],
        'inversion'=>["Invierte solo en lo que entiendas bien.","Diversifica tus inversiones."],
        'emergencia'=>["Ten un fondo de emergencia con al menos 3 meses de gastos.","No uses tu fondo de emergencia para ocio."],
        'finanzas'=>["La educación financiera es clave.","Gasta menos de lo que ganas."],
        'salario'=>["Cuando recibas tu salario, paga tus obligaciones primero.","Divide tu salario en porcentajes."],
        'objetivo'=>["Define objetivos financieros claros y alcanzables.","Ahorra con propósito."],
        'app'=>["Puedes usar apps como Fintonic, Wallet o Mobills.","Automatiza tus ahorros con aplicaciones bancarias."]
    ];

    foreach ($responses as $key => $possible_responses) {
        if (strpos($input, $key) !== false) {
            $response = $possible_responses[array_rand($possible_responses)];
            $_SESSION['chat_history'][] = ['bot'=>$response,'timestamp'=>date('Y-m-d H:i:s')]; 
            return $response;
        }
    }

    $default = "No entiendo bien tu pregunta. ¿Quieres que te ayude a administrar cierta cantidad de dinero o saber cómo ahorrar?";
    $_SESSION['chat_history'][] = ['bot'=>$default,'timestamp'=>date('Y-m-d H:i:s')]; 
    return $default;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $user_message = trim($_POST['message']); 
    if (empty($user_message)) {
        header('HTTP/1.1 400 Bad Request'); 
        echo json_encode(['error'=>'Mensaje vacío']);
        exit;
    }
    $bot_reply = chatbot_response($user_message); 
    header('Content-Type: application/json; charset=utf-8'); 
    echo json_encode([
        'user'=>htmlspecialchars($user_message),
        'bot'=>htmlspecialchars($bot_reply),
        'timestamp'=>date('Y-m-d H:i:s')
    ]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="icon" href="/mtf/MTF.png" type="imagen/png">
<title>Chatbot MTF</title>
<style>
body {margin:0;font-family:Arial,sans-serif;background:#121212;color:#fff;display:flex;flex-direction:column;min-height:100vh;}
.header {display:flex;justify-content:space-between;align-items:center;background:#1e1e1e;padding:15px;box-shadow:0 2px 5px rgba(0,0,0,0.5);position:relative;}
.logo {font-size:50px;font-weight:bold;text-shadow:0 0 10px #00e5ff;animation:blink 2s infinite;cursor:pointer;}
@keyframes blink {0%,100%{opacity:1;}50%{opacity:0.5;}}
.user-info {display:flex; align-items:center; gap:10px; font-size:14px; color:#00e5ff; font-weight:bold; flex-wrap:wrap;}
.fondos-info {font-size:14px;color:#fff; background:#00e5ff20; padding:4px 8px; border-radius:8px;}
.logout-btn {background-color:#ff4444;border:none;color:#fff;padding:6px 12px;font-size:12px;border-radius:8px;cursor:pointer;}
.logout-btn:hover {background-color:#cc0000;}
.container {flex:1;display:flex;justify-content:center;align-items:flex-start;gap:20px;padding:20px;flex-wrap:wrap;overflow:auto;}
.chatbox-container {background:#1e1e1e;border-radius:12px;padding:15px;max-width:700px;width:100%;display:flex;flex-direction:column;height:80vh;min-height:400px;}
#chatbox {flex:1;overflow-y:auto;padding:10px;background:#121212;border-radius:12px;margin-bottom:10px;}
.message {margin:8px 0;clear:both;max-width:70%;padding:10px 15px;border-radius:18px;line-height:1.5;position:relative;word-wrap: break-word;}
.user {background:#007bff;color:white; float:right;text-align:right;}
.bot {background:#e9ecef;color:#333; float:left;text-align:left;}
.message .timestamp {font-size:0.75em;color:#aaa;margin-top:5px;display:block;}
form {display:flex; gap:10px; flex-wrap:wrap;}
input[type="text"] {flex:1;padding:12px;font-size:1em;border-radius:25px;border:1px solid #ccc;outline:none;}
button {background:#00e5ff;border:none;color:#121212;padding:12px 25px;border-radius:25px;cursor:pointer;}
button:hover {background:#00bcd4;}
.clear-history-btn {background:#dc3545;color:white;border:none;padding:12px 25px;border-radius:25px; cursor:pointer;}
.clear-history-btn:hover {background:#b02a37;}
@media (max-width:768px){.header {flex-direction:column; align-items:flex-start;}}
</style>
</head>
<body>

<div class="header">
    <div class="logo" onclick="history.back()">MTF</div> <!-- regresar página anterior -->
    <div class="user-info">
        <span class="fondos-info">Fondos: $<?php echo number_format($fondos,0,',','.'); ?></span>
        <?php echo htmlspecialchars($nombreUsuario); ?>
        <form method="post" style="display:inline;"><input type="hidden" name="logout" value="1">
            <button type="submit" class="logout-btn">Cerrar sesión</button>
        </form>
    </div>
</div>

<div class="container">
    <div class="chatbox-container">
        <div id="chatbox">
            <?php
            foreach ($_SESSION['chat_history'] ?? [] as $entry) {
                $sender = isset($entry['user']) ? 'user' : 'bot';
                $text = htmlspecialchars($entry[$sender]);
                $timestamp = $entry['timestamp'];
                echo "<div class='message $sender'>$text<span class='timestamp'>$timestamp</span></div>";
            }
            ?>
        </div>

        <form id="chat-form" autocomplete="off">
            <input type="text" id="message" name="message" placeholder="Escribe tu mensaje" required />
            <button type="submit">Enviar</button>
        </form>

        <form method="get">
            <button type="submit" name="clear_history" value="1" class="clear-history-btn">Borrar historial</button>
        </form>
    </div>
</div>

<script>
const chatbox = document.getElementById('chatbox'); 
const form = document.getElementById('chat-form'); 
const input = document.getElementById('message'); 

function appendMessage(text,sender,timestamp){
    const div=document.createElement('div'); 
    div.classList.add('message',sender); 
    div.innerHTML=text+'<span class="timestamp">'+timestamp+'</span>'; 
    chatbox.appendChild(div); 
    chatbox.scrollTop=chatbox.scrollHeight; 
}

form.addEventListener('submit',function(e){
    e.preventDefault(); 
    const message=input.value.trim(); 
    if(!message) return; 
    appendMessage(message,'user',new Date().toISOString().replace('T',' ').slice(0,19)); 
    input.value=''; input.disabled=true; 

    fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'message='+encodeURIComponent(message)})
    .then(response=>response.json())
    .then(data=>{
        appendMessage(data.bot,'bot',data.timestamp); 
        input.disabled=false; input.focus(); 
    })
    .catch(()=>{
        appendMessage('Error al comunicarse con el servidor.','bot',new Date().toISOString().replace('T',' ').slice(0,19));
        input.disabled=false;
    });
});

<?php if(empty($_SESSION['chat_history'])): ?>
appendMessage('¡Hola! Soy tu asistente personal. ¿En qué te puedo colaborar?','bot',new Date().toISOString().replace('T',' ').slice(0,19));
<?php endif; ?>
</script>

</body>
</html>
