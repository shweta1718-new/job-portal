<?php
require_once 'config.php'; require_login(); $u=$_SESSION['user']; $pageTitle='Dashboard'; require 'header.php';
?>
<h1>Hello, <?= e($u['name']) ?></h1><p class="muted">Account type: <?= e(ucfirst($u['role'])) ?></p>
<div class="grid">
<?php if(in_array($u['role'],['employer','admin'],true)): ?>
<div class="card"><h3>Manage job listings</h3><p>Create and manage your vacancies.</p><a class="button" href="post_job.php">Post a job</a></div>
<div class="card"><h3>Applications</h3><p>Review applications received for your jobs.</p><a class="button" href="applications.php">View applications</a></div>
<?php endif; ?>
<?php if(in_array($u['role'],['jobseeker','admin'],true)): ?>
<div class="card"><h3>Find opportunities</h3><p>Search jobs and apply online.</p><a class="button" href="index.php">Browse jobs</a></div>
<div class="card"><h3>My applications</h3><p>Check your submitted applications.</p><a class="button" href="applications.php">Track applications</a></div>
<?php endif; ?>
</div>
<?php require 'footer.php'; ?>
