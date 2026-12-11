<?php
session_start();
function db(): PDO {
 static $pdo=null; if($pdo) return $pdo;
 $c=require __DIR__.'/config.php';
 $pdo=new PDO("mysql:host={$c['host']};dbname={$c['db']};charset={$c['charset']}",$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); return $pdo;
}
function json_out($data,int $code=200) { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data,JSON_UNESCAPED_UNICODE); exit; }
function require_admin(): void { if(empty($_SESSION['admin_id'])) json_out(['error'=>'กรุณาเข้าสู่ระบบผู้ดูแล'],401); }
function body(): array { return json_decode(file_get_contents('php://input'),true)??[]; }
function thai_day_open(): bool { return in_array((int)(new DateTime('now',new DateTimeZone('Asia/Bangkok')))->format('N'),[1,3,6],true); }
