<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");


$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gestion_tareas";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión: " . $conn->connect_error]);
    exit;
}


$method = $_SERVER["REQUEST_METHOD"];


if ($method === "GET") {
    if (isset($_GET["user_id"])) {
        $user_id = intval($_GET["user_id"]);

        $sql = "SELECT id, user_id, titulo, descripcion, estado, categoria, fecha_limite, created_at, updated_at 
                FROM tareas 
                WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $tareas = [];
        while ($row = $result->fetch_assoc()) {
            $tareas[] = $row;
        }

        echo json_encode($tareas, JSON_UNESCAPED_UNICODE);
        $stmt->close();
    } else {
        echo json_encode(["error" => "Falta el parámetro user_id"]);
    }
}


elseif ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data["user_id"], $data["titulo"], $data["descripcion"])) {
        $user_id = intval($data["user_id"]);
        $titulo = $data["titulo"];
        $descripcion = $data["descripcion"];
        $estado = $data["estado"] ?? "pendiente";
        $categoria = $data["categoria"] ?? "general";
        $fecha_limite = $data["fecha_limite"] ?? null;

        $sql = "INSERT INTO tareas (user_id, titulo, descripcion, estado, categoria, fecha_limite, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssss", $user_id, $titulo, $descripcion, $estado, $categoria, $fecha_limite);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Tarea creada correctamente", "id" => $stmt->insert_id]);
        } else {
            echo json_encode(["error" => "Error al crear tarea: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Faltan datos obligatorios"]);
    }
}


elseif ($method === "PUT") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data["id"])) {
        $id = intval($data["id"]);
        $titulo = $data["titulo"] ?? null;
        $descripcion = $data["descripcion"] ?? null;
        $estado = $data["estado"] ?? null;
        $categoria = $data["categoria"] ?? null;
        $fecha_limite = $data["fecha_limite"] ?? null;

        $sql = "UPDATE tareas SET 
                    titulo = COALESCE(?, titulo), 
                    descripcion = COALESCE(?, descripcion), 
                    estado = COALESCE(?, estado), 
                    categoria = COALESCE(?, categoria), 
                    fecha_limite = COALESCE(?, fecha_limite), 
                    updated_at = NOW()
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $titulo, $descripcion, $estado, $categoria, $fecha_limite, $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Tarea actualizada correctamente"]);
        } else {
            echo json_encode(["error" => "Error al actualizar tarea: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Falta el ID de la tarea"]);
    }
}


elseif ($method === "DELETE") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data["id"])) {
        $id = intval($data["id"]);

        $sql = "DELETE FROM tareas WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Tarea eliminada correctamente"]);
        } else {
            echo json_encode(["error" => "Error al eliminar tarea: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "Falta el ID de la tarea"]);
    }
}


else {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido"]);
}

$conn->close();
?>
