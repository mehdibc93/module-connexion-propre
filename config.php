<?php
declare(strict_types=1);
session_start();
const DB_HOST='127.0.0.1'; const DB_NAME='moduleconnexion'; const DB_USER='root'; const DB_PASS='';
$options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
try{$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,$options);}catch(PDOException $e){http_response_code(500);exit('Erreur connexion BDD');}
function is_logged_in():bool{return isset($_SESSION['user']);}
function is_admin():bool{return is_logged_in()&&($_SESSION['user']['login']??null)==='admin';}
function redirect(string $path):never{header('Location: '.$path);exit;}
