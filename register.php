<?php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??''));
    $password=$_POST['password']??''; $role=$_POST['role']??'jobseeker';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || !in_array($role,['jobseeker','employer'],true)) {
        $error='Enter a valid name/email, choose a role, and use a password of at least 8 characters.';
    } else {
        try {
            $s=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
            $s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            header('Location: login.php?registered=1'); exit;
        } catch (PDOException $ex) { $error='That email address is already registered.'; }
    }
}
$pageTitle='Create account'; require 'header.php'; ?>
<div class="form-card"><h1>Create account</h1><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" class="stack" data-validate>
<label>Full name<input name="name" required maxlength="100"></label>
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<label>Account type<select name="role"><option value="jobseeker">Job seeker</option><option value="employer">Employer</option></select></label>
<button>Create account</button></form><p>Already registered? <a href="login.php">Login</a></p></div>
<?php require 'footer.php'; ?>
