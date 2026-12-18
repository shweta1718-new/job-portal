<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle) : 'CareerConnect Job Portal' ?></title>
<link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">CareerConnect</a><nav>
<a href="index.php">Jobs</a>
<?php if (!empty($_SESSION['user'])): ?>
<a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a>
<?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?>
</nav></header><main class="container">
