<?php
session_start();
$user_id = $_SESSION['user_id'] ?? 1; 
$user_name = $_SESSION['user_name'] ?? 'Usuario';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<meta charset="UTF-8">
<title>Dashboard</title>
<style>
    .card-summary {
        color: #fff;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
    }
    .btn-custom {
        margin-top: 10px;
    }
</style>
</head>
<body>

<div class="top-bar">
    <h1>Bienvenido, <?php echo htmlspecialchars($user_name); ?></h1>
</div>
<script>
function logout(){
    fetch('logout.php')
        .then(() => {
            window.location.href = 'index.php';
        });
}
</script>
<div class="container mt-4">
    <td></td>
    <div class="d-flex gap-3 mt-3 flex-wrap">
        <div class="card-summary bg-primary col-sm">
            <h4>Total Tareas</h4>
            <p id="total">0</p>
        </div>
        <div class="card-summary bg-warning col-sm">
            <h4>Pendientes</h4>
            <p id="pendiente">0</p>
        </div>
        <div class="card-summary bg-info text-dark col-sm">
            <h4>En Progreso</h4>
            <p id="enprogreso">0</p>
        </div>
        <div class="card-summary bg-success col-sm">
            <h4>Completadas</h4>
            <p id="completada">0</p>
        </div>
    </div>
    <div class="mt-3">
        <button onclick="goToTasks()" class="btn btn-dark btn-custom">Ver Tareas</button>
        <button onclick="viewReports()" class="btn btn-secondary btn-custom">Ver Reportes</button>
        <button onclick="logout()" class="btn btn-outline-primary btn-custom">Cerrar Sesión</button>
    </div>

    <div id="reportes-container" class="mt-4"></div>
</div>
<script>
const user_id = <?php echo $user_id; ?>;

function goToTasks(){
    window.location.href = 'tasks-service/tasks_list.php';
}

function loadSummary(){
    fetch(`api_gateway.php?service=reports&user_id=${user_id}`)
    .then(res=>res.json())
    .then(data=>{
        document.getElementById('total').innerText = (data.pendiente||0) + (data.en_progreso||0) + (data.completada||0);
        document.getElementById('pendiente').innerText = data.pendiente||0;
        document.getElementById('enprogreso').innerText = data.en_progreso||0;
        document.getElementById('completada').innerText = data.completada||0;
    });
}

loadSummary();

function viewReports() {
    const container = document.getElementById('reportes-container');
    container.innerHTML = 'Cargando reportes...';

    // Llamada al API Gateway
    fetch(`api_gateway.php?service=reports&user_id=${user_id}`)

        .then(res => res.json())
        .then(data => {
    // Si viene un objeto, lo convertimos en un arreglo de un solo elemento
    if (!Array.isArray(data)) {
        if (data) data = [data];  // Convierte objeto en arreglo
        else data = [];           // Si es null/undefined, lo dejamos vacío
    }

    if(data.error){
        container.innerHTML = `<p style="color:red;">Error: ${data.error}</p>`;
        return;
    }

    if(data.length === 0){
        container.innerHTML = '<p>No hay reportes disponibles.</p>';
        return;
    }

    // Crear tabla con resultados
    let html = '<table border="1" cellpadding="5"><tr>';
    for(let key in data[0]){
        html += `<th>${key}</th>`;
    }
    html += '</tr>';

    data.forEach(r => {
        html += '<tr>';
        for(let key in r){
            html += `<td>${r[key]}</td>`;
        }
        html += '</tr>';
    });

    html += '</table>';
    container.innerHTML = html;
})
}
</script>

</body>
</html>
