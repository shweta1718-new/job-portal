<?php
require_once 'config.php'; require_role('employer'); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title=trim($_POST['title']??''); $company=trim($_POST['company']??''); $location=trim($_POST['location']??''); $description=trim($_POST['description']??'');
    if(!$title||!$company||!$location||!$description) $error='Please complete every field.';
    else { $s=$pdo->prepare('INSERT INTO jobs(employer_id,title,company,location,description) VALUES(?,?,?,?,?)');
        $s->execute([$_SESSION['user']['id'],$title,$company,$location,$description]); header('Location: dashboard.php'); exit; }
}
$pageTitle='Post a job'; require 'header.php'; ?>
<div class="form-card"><h1>Post a job</h1><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="stack"><label>Job title<input name="title" required></label><label>Company<input name="company" required></label>
<label>Location<input name="location" required></label><label>Description<textarea name="description" rows="7" required></textarea></label><button>Publish job</button></form></div>
<?php require 'footer.php'; ?>
