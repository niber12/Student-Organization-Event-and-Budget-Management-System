<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header('Location: '.$url); exit; }
function user() { return $_SESSION['user'] ?? null; }
function require_login() { if (!user()) redirect('login.php'); }
function require_role($roles) { require_login(); if (!in_array(user()['role'], (array)$roles, true)) { http_response_code(403); exit('Access denied.'); } }
function flash($message, $type='success') { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash() { if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']); } }
function csrf_field() { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function verify_csrf() { if ($_SERVER['REQUEST_METHOD']==='POST' && (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']))) { http_response_code(419); exit('Invalid form token. Please go back and try again.'); } }
function current_org_id($pdo) { $s=$pdo->prepare('SELECT organization_id FROM memberships WHERE user_id=? AND status="approved" ORDER BY id LIMIT 1'); $s->execute([user()['id']]); return $s->fetchColumn() ?: null; }
function money($n) { return number_format((float)$n, 2); }
