<?php
// Mostrar todos los errores para depuración
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL); 

// Iniciar sesión para manejar datos de usuario
session_start(); 

// Si no hay usuario logueado, redirigir al login
if (!isset($_SESSION['usuario'])) { 
    header("Location: mtf.php"); 
    exit(); 
}

// Datos de conexión a la base de datos
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "mtf"; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname); 

// Verificar conexión
if ($conn->connect_error) { 
    die("Error de conexión: " . $conn->connect_error); 
}

// Obtener ID del usuario actual
$usuario_id = $_SESSION['usuario']['id']; 

// Manejo de POST para agregar o eliminar entradas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) { 
    $accion = $_POST['accion']; 

    // Si la acción es agregar entrada
    if ($accion === 'agregar') { 
        $descripcion = trim($_POST['descripcion'] ?? ''); 
        $monto = (float)($_POST['monto'] ?? 0); 
        $tipo = $_POST['tipo'] ?? 'movimientos'; 
        if ($tipo !== 'movimientos' && $tipo !== 'inversiones' && $tipo !== 'ahorros') $tipo = 'movimientos'; 

        // Validar datos
        if ($descripcion === '' || $monto <= 0) { 
            http_response_code(400); 
            exit(json_encode(['status'=>'error'])); 
        }

        // Insertar entrada en la base de datos
        $stmt = $conn->prepare("INSERT INTO entradas (usuario_id, descripcion, monto, tipo, fecha) VALUES (?, ?, ?, ?, NOW())"); 
        $stmt->bind_param("isds", $usuario_id, $descripcion, $monto, $tipo); 
        $ok = $stmt->execute(); 

        // Obtener ID recién insertado
        $id = $stmt->insert_id; 
        $stmt->close(); 

        // Actualizar fondos del usuario
        if ($ok) { 
            if ($tipo === 'ahorros') { 
                $stmt2 = $conn->prepare("UPDATE usuarios SET fondos = fondos + ? WHERE id = ?"); 
            } else { 
                $stmt2 = $conn->prepare("UPDATE usuarios SET fondos = fondos - ? WHERE id = ?"); 
            }
            $stmt2->bind_param("di", $monto, $usuario_id); 
            $stmt2->execute(); 
            $stmt2->close(); 

            // Actualizar fondos en la sesión
            $res = $conn->query("SELECT fondos FROM usuarios WHERE id = $usuario_id"); 
            if ($res && $res->num_rows === 1) { 
                $_SESSION['usuario']['fondos'] = $res->fetch_assoc()['fondos']; 
            } 
        }

        // Devolver resultado en JSON
        exit(json_encode(['status'=>'ok','id'=>$id])); 
    }

    // Si la acción es eliminar entrada
    if ($accion === 'eliminar') { 
        $id = (int)($_POST['id'] ?? 0); 
        if ($id <= 0) exit("error"); 

        // Obtener monto y tipo para actualizar fondos
        $res0 = $conn->query("SELECT monto, tipo FROM entradas WHERE id = $id AND usuario_id = $usuario_id"); 
        if ($res0->num_rows !== 1) exit("error"); 
        $row = $res0->fetch_assoc(); 
        $monto = (float)$row['monto']; 
        $tipo = $row['tipo']; 

        // Eliminar entrada de la base de datos
        $ok = $conn->query("DELETE FROM entradas WHERE id = $id AND usuario_id = $usuario_id"); 
        if ($ok) { 
            // Ajustar fondos según tipo
            if ($tipo === 'ahorros') $conn->query("UPDATE usuarios SET fondos = fondos - $monto WHERE id = $usuario_id"); 
            else $conn->query("UPDATE usuarios SET fondos = fondos + $monto WHERE id = $usuario_id"); 

            // Actualizar sesión con fondos nuevos
            $res = $conn->query("SELECT fondos FROM usuarios WHERE id = $usuario_id"); 
            if ($res && $res->num_rows === 1) $_SESSION['usuario']['fondos'] = $res->fetch_assoc()['fondos']; 
        } 
        exit($ok ? "ok" : "error"); 
    }
}

// Obtener todas las entradas del usuario
$entradas = []; 
$res = $conn->query("SELECT id, descripcion, monto, tipo, fecha FROM entradas WHERE usuario_id = $usuario_id ORDER BY fecha ASC"); 
if ($res) while($row = $res->fetch_assoc()) $entradas[] = $row; 

// Cerrar conexión
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<link rel="icon" href="/mtf/MTF.png" type="imagen/png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meta Financiera - Estrategia</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Estilos generales */
body { background:#000; color:#00f0ff; font-family:Arial,sans-serif; margin:0; padding:0; }
.header { display:flex; justify-content:space-between; align-items:center; background:#001f26; padding:10px 20px; }
.logo { font-size:26px; font-weight:bold; color:#00f0ff; cursor:pointer; text-decoration:none; }
.user-info { font-size:16px; }
.tabs { display:flex; justify-content:center; gap:10px; margin:20px 0; flex-wrap:wrap; }
.tab-button { padding:10px 20px; background:#003d4d; border:none; color:white; cursor:pointer; border-radius:8px; }
.tab-button.active { background:#00f0ff; color:#000; }
.form-section { display:flex; justify-content:center; flex-wrap:wrap; gap:10px; margin:20px auto; max-width:700px; }
input, button { padding:10px; border:none; border-radius:6px; font-size:16px; }
input { width:200px; background:#001f26; color:#00f0ff; }
.add-btn { background:#00f0ff; color:#000; cursor:pointer; }
.entries { max-width:700px; margin:0 auto 30px auto; }
.entry { background:#001f26; margin-top:10px; padding:10px; border-radius:6px; display:flex; justify-content:space-between; align-items:center; }
.delete-btn { background:red; color:white; border:none; border-radius:5px; padding:5px 10px; cursor:pointer; }
#grafico { max-width:800px; margin:40px auto; background:#001f26; padding:20px; border-radius:12px; }
@media screen and (max-width:600px) { input { width:100%; } }
</style>
</head>
<body>

<!-- Header con logo y datos de usuario -->
<div class="header">
    <a class="logo" href="bienvenido2.php">MTF</a>
    <div class="user-info">Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']['nombre_de_usuario']); ?></strong> | Fondos: $<?php echo number_format($_SESSION['usuario']['fondos'],2); ?></div>
</div>

<!-- Tabs -->
<div class="tabs">
    <button class="tab-button active" onclick="changeTab('movimientos', event)">Movimientos</button>
    <button class="tab-button" onclick="changeTab('inversiones', event)">Inversiones</button>
    <button class="tab-button" onclick="changeTab('ahorros', event)">Ahorros y Metas</button>
    <button class="tab-button" onclick="changeTab('historial', event)">Historial</button>
</div>

<!-- Formulario de ingreso -->
<div class="form-section" id="formulario">
    <input type="text" id="descripcion" placeholder="Descripción completa">
    <input type="number" id="monto" placeholder="Monto ($)" step="0.01">
    <button class="add-btn" onclick="agregarEntrada()">Agregar</button>
</div>

<!-- Lista de entradas -->
<div class="entries" id="lista"></div>

<!-- Gráfico -->
<div>
    <canvas id="grafico" height="400"></canvas>
</div>

<script>
// Variables para tipo actual y datos
let tipoActual = 'movimientos';
let grafico;
let datos = { movimientos: [], inversiones: [], ahorros: [], historial: [] };

// Traer entradas desde PHP
const entradasPHP = <?php echo json_encode($entradas); ?>;
entradasPHP.forEach(e => { if(datos[e.tipo]) datos[e.tipo].push(e); });

// Cambiar tab
function changeTab(tipo, e){
    tipoActual = tipo; 
    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    e.target.classList.add('active'); 
    document.getElementById('formulario').style.display = (tipo==='historial')?'none':'flex'; 
    renderizar(); 
}

// Agregar entrada vía AJAX
function agregarEntrada(){
    const desc = document.getElementById('descripcion').value.trim(); 
    const monto = parseFloat(document.getElementById('monto').value); 
    if(!desc || isNaN(monto)) return; 

    fetch("",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`accion=agregar&descripcion=${encodeURIComponent(desc)}&monto=${monto}&tipo=${tipoActual}`
    }).then(r=>r.json())
    .then(res=>{
        if(res.status==="ok"){
            // Agregar a datos locales con ID real
            datos[tipoActual].push({id:res.id,descripcion:desc,monto:monto,tipo:tipoActual,fecha:new Date().toLocaleString()});
            renderizar();
            document.getElementById('descripcion').value=''; 
            document.getElementById('monto').value=''; 

            // Scroll automático hacia abajo
            const lista = document.getElementById('lista'); 
            lista.scrollTop = lista.scrollHeight; 
        } else alert("Error al guardar"); 
    });
}

// Eliminar entrada vía AJAX
function eliminarEntrada(id){
    if(!confirm("¿Eliminar esta entrada?")) return; 
    fetch("",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:`accion=eliminar&id=${id}`
    }).then(r=>r.text()).then(r=>{
        if(r==="ok"){
            // Remover del array local
            for(let tipo of ['movimientos','inversiones','ahorros']){
                datos[tipo] = datos[tipo].filter(e => e.id !== id);
            }
            renderizar(); 
        } else alert("Error al eliminar"); 
    });
}

// Renderizar lista y gráfico
function renderizar(){
    const lista=document.getElementById('lista'); 
    lista.innerHTML=''; 
    let mostrar = tipoActual==='historial'?[...datos.movimientos,...datos.inversiones,...datos.ahorros].sort((a,b)=>new Date(a.fecha)-new Date(b.fecha)):datos[tipoActual]; 

    mostrar.forEach(entry=>{
        const div=document.createElement('div'); 
        div.className='entry'; 
        div.innerHTML=`<div><strong>${escapeHtml(entry.descripcion)}</strong>: $${parseFloat(entry.monto).toLocaleString("es-CO",{minimumFractionDigits:2})}<br><small>${entry.fecha} — <em>${entry.tipo}</em></small></div>
        <button class="delete-btn" onclick="eliminarEntrada(${entry.id})">Eliminar</button>`; 
        lista.appendChild(div); 
    }); 

    // Scroll automático para movimientos
    if(tipoActual==='movimientos') lista.scrollTop = lista.scrollHeight;

    if(tipoActual!=='historial') graficar(mostrar); 
}

// Dibujar gráfico con Chart.js
function graficar(data){
    const ctx=document.getElementById('grafico').getContext('2d'); 
    if(grafico) grafico.destroy(); 
    grafico=new Chart(ctx,{
        type:'line',
        data:{
            labels:data.map(d=>d.descripcion),
            datasets:[{
                label:'Monto ($)',
                data:data.map(d=>parseFloat(d.monto)),
                fill:false,
                borderColor:'#00f0ff',
                tension:0.3,
                pointBackgroundColor:'#00f0ff',
                pointRadius:5,
                pointHoverRadius:8
            }]
        },
        options:{
            responsive:true,
            plugins:{
                legend:{labels:{color:'#00f0ff'}},
                tooltip:{callbacks:{label:context=>`$${context.raw.toLocaleString("es-CO",{minimumFractionDigits:2})}`}}
            },
            scales:{
                x:{ticks:{color:'#00f0ff'},grid:{color:'#003d4d'}},
                y:{ticks:{color:'#00f0ff'},grid:{color:'#003d4d'}}
            }
        }
    });
}

// Escapar texto para seguridad
function escapeHtml(text){
    const map={'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}; 
    return String(text).replace(/[&<>"']/g,m=>map[m]); 
}

// Renderizar al inicio
renderizar();
</script>
</body>
</html>
