<?php
session_start(); // <- Asegúrate de iniciar sesión al principio
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");



$service = $_GET['service'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];


switch($service){
    case 'users':
    $url = "http://localhost/microservicios-tarea/users-service/users.php";
    break;

    case 'tasks':
        $url = "tasks-service/tasks.php";
        break;
    case 'reports':
    $url = "http://localhost:5000/reports";
    break;

    case 'reports':
 
        $url = "http://localhost:5000/reports";
        break;
    default:
        http_response_code(400);
        echo json_encode(["error"=>"Servicio no válido"]);
        exit;
        
}


if(!empty($_GET)){
    $query = $_GET;
    unset($query['service']); 
    if(!empty($query)){
        $url .= '?' . http_build_query($query);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


if($method === "POST"){
    $payload = file_get_contents("php://input");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
} elseif(in_array($method, ["PUT","DELETE"])){
    $payload = file_get_contents("php://input");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
}


$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);


$data = json_decode($response,true);


if($service === 'users' && isset($data['success']) && $data['success'] && isset($data['user_id'])){
    $_SESSION['user_id'] = $data['user_id'];
    $_SESSION['user_name'] = $data['name'];
}

http_response_code($httpcode);
echo $response;
?>
