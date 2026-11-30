<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$config = require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false]); exit; }
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??'');
$subject=trim($_POST['subject']??''); $message=trim($_POST['message']??'');
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$message===''){ http_response_code(422); echo json_encode(['ok'=>false,'error'=>'invalid']); exit; }
try{ $st=db()->prepare("INSERT INTO contacts(name,email,phone,subject,message) VALUES(?,?,?,?,?)"); $st->execute([$name,$email,$phone,$subject,$message]); echo json_encode(['ok'=>true]); }
catch(Throwable $e){ http_response_code(500); echo json_encode(['ok'=>false]); }
