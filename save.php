<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['midnight_access']) || empty($_SESSION['friend_name'])) { http_response_code(403); echo json_encode(['ok'=>false]); exit; }
if (!is_unlocked()) { http_response_code(423); echo json_encode(['ok'=>false,'message'=>'Not unlocked yet']); exit; }
$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!isset($_SESSION['csrf']) || !hash_equals((string)$_SESSION['csrf'], (string)$csrf)) { http_response_code(403); echo json_encode(['ok'=>false,'message'=>'Invalid request token']); exit; }
$data = json_decode(file_get_contents('php://input') ?: '', true);
if (!is_array($data) || !isset($data['answers']) || !is_array($data['answers'])) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }
$name = trim((string)$_SESSION['friend_name']);
$answers = [];
foreach (array_slice($data['answers'], 0, 10) as $a) {
 if (!is_array($a)) continue;
 $answers[] = ['question'=>mb_substr(strip_tags((string)($a['question'] ?? '')),0,240),'answer'=>mb_substr(strip_tags((string)($a['answer'] ?? '')),0,240)];
}
$dir = __DIR__ . '/private-data';
if (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir)) { http_response_code(500); echo json_encode(['ok'=>false]); exit; }
$file = $dir . '/answers.jsonl';
$record = ['submitted_at'=>date(DATE_ATOM),'friend_name'=>$name,'answers'=>$answers,'door_reveal'=>mb_substr(strip_tags((string)($data['door_reveal'] ?? '')),0,500)];
file_put_contents($file,json_encode($record,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL,FILE_APPEND|LOCK_EX);
echo json_encode(['ok'=>true]);
