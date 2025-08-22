<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../includes/config.php";

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

if($method !== "POST"){
    http_response_code(405);
    echo json_encode(['error'=>'Método no permitido']);
    exit;
}


$action = $data['action'] ?? '';

if($action === 'login'){
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    if(!$email || !$password){
        echo json_encode(['success'=>false,'error'=>'Faltan datos']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        echo json_encode(['success'=>true,'user_id'=>$user['id'],'name'=>$user['name']]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Credenciales inválidas']);
    }

} elseif($action === 'register'){
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if(!$name || !$email || !$password){
        echo json_encode(['success'=>false,'error'=>'Faltan datos']);
        exit;
    }


    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()){
        echo json_encode(['success'=>false,'error'=>'Email ya registrado']);
        exit;
    }

    $pass_hash = password_hash($password,PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users(name,email,password,created_at,updated_at) VALUES(?,?,?,NOW(),NOW())");
    if($stmt->execute([$name,$email,$pass_hash])){
        echo json_encode(['success'=>true,'user_id'=>$pdo->lastInsertId(),'name'=>$name]);
    } else {
        echo json_encode(['success'=>false,'error'=>'Error al registrar']);
    }
} else {
    echo json_encode(['error'=>'Acción no válida']);
}
?>
