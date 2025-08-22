<?php
session_start();
$data = json_decode(file_get_contents('php://input'), true);
$_SESSION['user_id'] = $data['user_id'];
$_SESSION['user_name'] = $data['user_name'];
echo json_encode(['success'=>true]);
?>
