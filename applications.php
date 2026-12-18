<?php
require_once 'config.php'; require_login(); $u=$_SESSION['user'];
if($_SERVER['REQUEST_METHOD']==='POST' && in_array($u['role'],['employer','admin'],true)) {
 $app=(int)($_POST['application_id']??0); $status=$_POST['status']??'Pending';
 if(in_array($status,['Pending','Reviewed','Shortlisted','Rejected'],true)) {
   $sql="UPDATE applications a JOIN jobs j ON j.id=a.job_id SET a.status=? WHERE a.id=?";
   $args=[$status,$app];
   if($u['role']!=='admin') { $sql.=" AND j.employer_id=?"; $args[]=$u['id']; }
   $pdo->prepare($sql)->execute($args);
 }
}
if($u['role']==='jobseeker') {
 $s=$pdo->prepare('SELECT a.*,j.title,j.company FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.applicant_id=? ORDER BY a.applied_at DESC'); $s->execute([$u['id']]);
} elseif($u['role']==='admin') {
 $s=$pdo->query('SELECT a.*,j.title,j.company,u.name AS applicant_name,u.email FROM applications a JOIN jobs j ON j.id=a.job_id JOIN users u ON u.id=a.applicant_id ORDER BY a.applied_at DESC');
} else {
 $s=$pdo->prepare('SELECT a.*,j.title,j.company,u.name AS applicant_name,u.email FROM applications a JOIN jobs j ON j.id=a.job_id JOIN users u ON u.id=a.applicant_id WHERE j.employer_id=? ORDER BY a.applied_at DESC'); $s->execute([$u['id']]);
}
$rows=$s->fetchAll(); $pageTitle='Applications'; require 'header.php'; ?>
<h1><?= $u['role']==='jobseeker'?'My applications':'Received applications' ?></h1>
<?php if(!$rows): ?><div class="panel">No applications yet.</div><?php endif; ?>
<?php foreach($rows as $a): ?><article class="card"><h3><?=e($a['title'])?> · <?=e($a['company'])?></h3>
<?php if($u['role']!=='jobseeker'): ?><p>Applicant: <?=e($a['applicant_name'])?> (<?=e($a['email'])?>)</p><p>Cover note: <?=nl2br(e($a['cover_note']))?></p>
<form method="post" class="inline"><input type="hidden" name="application_id" value="<?=$a['id']?>"><select name="status"><?php foreach(['Pending','Reviewed','Shortlisted','Rejected'] as $st): ?><option <?=$a['status']===$st?'selected':''?>><?=$st?></option><?php endforeach; ?></select><button>Update status</button></form>
<?php else: ?><p>Status: <strong><?=e($a['status'])?></strong></p><?php endif; ?>
<small>Applied: <?=e($a['applied_at'])?></small></article><?php endforeach; ?>
<?php require 'footer.php'; ?>
