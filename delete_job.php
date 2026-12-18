<?php
require_once 'config.php'; require_role('employer');
if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Method not allowed'); }
$id=(int)($_POST['id']??0);
if($_SESSION['user']['role']==='admin') $s=$pdo->prepare('DELETE FROM jobs WHERE id=?');
else $s=$pdo->prepare('DELETE FROM jobs WHERE id=? AND employer_id=?');
$args=$_SESSION['user']['role']==='admin'?[$id]:[$id,$_SESSION['user']['id']];
$s->execute($args); header('Location: dashboard.php'); exit;
