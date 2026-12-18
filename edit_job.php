<?php
require_once 'config.php'; require_role('employer'); $id=(int)($_GET['id']??0);
$s=$pdo->prepare('SELECT * FROM jobs WHERE id=?'); $s->execute([$id]); $job=$s->fetch();
if(!$job || ($job['employer_id']!=$_SESSION['user']['id'] && $_SESSION['user']['role']!=='admin')) exit('Job not found or access denied.');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $data=[trim($_POST['title']??''),trim($_POST['company']??''),trim($_POST['location']??''),trim($_POST['description']??'')];
 if(in_array('', $data,true)) $error='Complete all fields.';
 else { $s=$pdo->prepare('UPDATE jobs SET title=?,company=?,location=?,description=? WHERE id=?'); $s->execute([...$data,$id]); header('Location: dashboard.php'); exit; }
}
$pageTitle='Edit job'; require 'header.php'; ?>
<div class="form-card"><h1>Edit job</h1><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?>
<form method="post" class="stack"><label>Title<input name="title" required value="<?=e($job['title'])?>"></label>
<label>Company<input name="company" required value="<?=e($job['company'])?>"></label><label>Location<input name="location" required value="<?=e($job['location'])?>"></label>
<label>Description<textarea name="description" rows="7" required><?=e($job['description'])?></textarea></label><button>Save changes</button></form></div>
<?php require 'footer.php'; ?>
