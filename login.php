<?php
require_once 'config.php'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $s=$pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([strtolower(trim($_POST['email']??''))]); $u=$s->fetch();
    if ($u && password_verify($_POST['password']??'', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
        header('Location: dashboard.php'); exit;
    } else $error='Incorrect email or password.';
}
$pageTitle='Login'; require 'header.php'; ?>
<div class="form-card"><h1>Welcome back</h1>
<?php if(isset($_GET['registered'])): ?><p class="success">Account created. Please log in.</p><?php endif; ?>
<?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="stack"><label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" required></label><button>Login</button></form>
<p>New here? <a href="register.php">Create an account</a></p></div>
<?php require 'footer.php'; ?>
