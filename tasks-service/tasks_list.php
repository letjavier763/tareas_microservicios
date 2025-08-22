<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Tareas</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f9fc;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background-color: #4a90e2;
            color: #fff;
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:nth-child(even) {
            background-color: #f2f4f8;
        }
        button {
            padding: 6px 12px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
        }
        .btn-create {
            background-color: #2ecc71;
            color: #fff;
        }
        .btn-create:hover { background-color: #27ae60; }
        .btn-edit { background-color: #f1c40f; color: #fff; }
        .btn-edit:hover { background-color: #d4ac0d; }
        .btn-delete { background-color: #e74c3c; color: #fff; }
        .btn-delete:hover { background-color: #c0392b; }
        .btn-logout { background-color: #34495e; color: #fff; float: right; }
        .btn-logout:hover { background-color: #2c3e50; }
    </style>
</head>
<body>

<h1>Mis Tareas</h1>
<button class="btn-create" onclick="window.location.href='tasks_form.php'">➕ Crear Tarea</button>
<button class="btn-logout" onclick="window.location.href='../dashboard.php'">Inicio</button>


<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Categoría</th>
            <th>Fecha límite</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="tasksTable"></tbody>
</table>

<script>
const userId = <?= $user_id ?>;
const tasksTable = document.getElementById('tasksTable');

function fetchTasks(){
    fetch('tasks.php?user_id=' + userId)
    .then(res => res.json())
    .then(tasks => {
        tasksTable.innerHTML = '';
        tasks.forEach(task => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${task.id}</td>
                <td>${task.titulo}</td>
                <td>${task.descripcion}</td>
                <td>${task.estado}</td>
                <td>${task.categoria}</td>
                <td>${task.fecha_limite ?? ''}</td>
                <td>
                    <button class="btn-edit" onclick="editTask(${task.id})">✏️ Editar</button>
                    <button class="btn-delete" onclick="deleteTask(${task.id})">🗑️ Eliminar</button>
                </td>
            `;
            tasksTable.appendChild(tr);
        });
    });
}

function editTask(id){
    window.location.href = 'tasks_form.php?id=' + id;
}

function deleteTask(id){
    if(!confirm('¿Seguro que quieres eliminar esta tarea?')) return;
    fetch('tasks.php', {
        method: 'DELETE',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id})
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message || "Tarea eliminada");
        fetchTasks();
    });
}

fetchTasks();
</script>
</body>
</html>
