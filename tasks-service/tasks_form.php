<?php
require_once "config.php";
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$id = $_GET['id'] ?? null;
$titulo = "";
$descripcion = "";
$estado = "pendiente";
$categoria = "";
$fecha_limite = "";

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($task) {
        $titulo = $task['titulo'];
        $descripcion = $task['descripcion'];
        $estado = $task['estado'];
        $categoria = $task['categoria'];
        $fecha_limite = $task['fecha_limite'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? "Editar Tarea" : "Crear Tarea" ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f7f9fc; padding: 20px; }
        h2 { color: #333; }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        input, textarea, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        button {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 5px;
            transition: 0.2s;
        }
        button[type="submit"] {
            background: #2ecc71;
            color: #fff;
        }
        button[type="submit"]:hover { background: #27ae60; }
        button[type="button"] {
            background: #e74c3c;
            color: #fff;
        }
        button[type="button"]:hover { background: #c0392b; }
    </style>
</head>
<body>

<h2><?= $id ? "Editar Tarea" : "Crear Tarea" ?></h2>
<form id="taskForm">
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
    <input type="text" name="titulo" placeholder="Título" value="<?= htmlspecialchars($titulo) ?>" required>
    <textarea name="descripcion" placeholder="Descripción" required><?= htmlspecialchars($descripcion) ?></textarea>
    <select name="estado">
        <option value="pendiente" <?= $estado=="pendiente"?"selected":"" ?>>Pendiente</option>
        <option value="en_progreso" <?= $estado=="en_progreso"?"selected":"" ?>>En progreso</option>
        <option value="completada" <?= $estado=="completada"?"selected":"" ?>>Completada</option>
    </select>
    <input type="text" name="categoria" placeholder="Categoría" value="<?= htmlspecialchars($categoria) ?>">
    <input type="date" name="fecha_limite" value="<?= $fecha_limite ?>">
    <button type="submit"><?= $id ? "Actualizar" : "Crear" ?></button>
    <button type="button" onclick="window.location.href='tasks_list.php'">Cancelar</button>
</form>

<script>
const form = document.getElementById('taskForm');
form.addEventListener('submit', function(e){
    e.preventDefault();
    const formData = Object.fromEntries(new FormData(form).entries());
    formData.user_id = <?= $user_id ?>;
    const method = formData.id ? 'PUT' : 'POST';

    fetch('tasks.php', {
        method: method,
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData)
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message || (data.success?"Operación exitosa":"Error"));
        window.location.href = 'tasks_list.php';
    });
});
</script>

</body>
</html>
