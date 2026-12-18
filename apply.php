<?php
require_once 'config.php'; $id=(int)($_GET['id']??0);
$s=$pdo->prepare('SELECT jobs.*,users.name AS employer_name FROM jobs JOIN users ON users.id=jobs.employer_id WHERE jobs.id=?');
$s->execute([$id]); $job=$s->fetch(); if(!$job) exit('Job not found.');
$error=''; $message='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 require_role('jobseeker');
 try { $s=$pdo->prepare('INSERT INTO applications(job_id,applicant_id,cover_note) VALUES(?,?,?)');
 $s->execute([$id,$_SESSION['user']['id'],trim($_POST['cover_note']??'')]); $message='Your application has been submitted.'; }
 catch(PDOException $ex) { $error='You have already applied for this job.'; }
}
$pageTitle='Job details'; require 'header.php'; ?>
<article class="card"><span class="tag"><?=e($job['location'])?></span><h1><?=e($job['title'])?></h1><h3><?=e($job['company'])?></h3>
<p><?=nl2br(e($job['description']))?></p><small>Posted by <?=e($job['employer_name'])?></small></article>
<?php if($message): ?><p class="success"><?=e($message)?></p><?php endif; ?><?php if($error): ?><p class="error"><?=e($error)?></p><?php endif; ?>
<?php if(empty($_SESSION['user'])): ?><p><a href="login.php">Login</a> as a job seeker to apply.</p>
<?php elseif($_SESSION['user']['role']==='jobseeker' && !$message): ?>
<div class="form-card"><h2>Apply for this job</h2><form method="post" class="stack"><label>Short cover note<textarea name="cover_note" rows="4" placeholder="Tell the employer why you're interested."></textarea></label><button>Submit application</button></form></div>
<?php endif; require 'footer.php'; ?>
