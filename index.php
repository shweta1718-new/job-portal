<?php
require_once 'config.php';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT jobs.*, users.name AS employer_name FROM jobs JOIN users ON users.id=jobs.employer_id";
$params = [];
if ($q !== '') {
    $sql .= " WHERE jobs.title LIKE ? OR jobs.company LIKE ? OR jobs.location LIKE ?";
    $like = "%$q%"; $params = [$like,$like,$like];
}
$sql .= " ORDER BY jobs.created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $jobs = $stmt->fetchAll();
$pageTitle = 'Find Jobs'; require 'header.php';
?>
<section class="hero"><h1>Find your next opportunity</h1><p>Discover jobs and take the next step in your career.</p>
<form class="search" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search title, company or location"><button>Search jobs</button></form></section>
<h2>Latest opportunities</h2>
<?php if (!$jobs): ?><div class="panel">No jobs found. Try another search.</div><?php endif; ?>
<div class="grid"><?php foreach ($jobs as $job): ?>
<article class="card"><span class="tag"><?= e($job['location']) ?></span><h3><?= e($job['title']) ?></h3>
<strong><?= e($job['company']) ?></strong><p><?= e(mb_strimwidth($job['description'],0,150,'...')) ?></p>
<small>Posted by <?= e($job['employer_name']) ?> · <?= e($job['created_at']) ?></small>
<div class="actions"><a class="button" href="apply.php?id=<?= (int)$job['id'] ?>">View / Apply</a></div></article>
<?php endforeach; ?></div>
<?php require 'footer.php'; ?>
