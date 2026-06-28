<?php
session_start();
require_once 'includes/mysqli_connect.php';
if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role']==='admin' ? '/JCMOTODrive/admin/dashboard.php' : '/JCMOTODrive/index.php'));
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email && $pass) {
        $stmt = mysqli_prepare($conn, "SELECT user_id,first_name,last_name,password_hash,role,is_active FROM users WHERE email=?");
        mysqli_stmt_bind_param($stmt,'s',$email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);
        if ($user && $user['is_active'] && password_verify($pass, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['name']      = $user['first_name'].' '.$user['last_name'];
            $_SESSION['role']      = $user['role'];
            header('Location: ' . ($user['role']==='admin' ? '/JCMOTODrive/admin/dashboard.php' : '/JCMOTODrive/index.php'));
            exit;
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    } else { $error = 'Please fill in all fields.'; }
}
$page_title = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login | JC MotoDrive</title>
<link rel="stylesheet" href="/JCMOTODrive/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:radial-gradient(ellipse at center,#1a0808 0%,#0d0d0d 100%);padding:2rem;">
  <div class="form-box" style="max-width:440px;">
    <div class="form-logo">
      <img src="/JCMOTODrive/assets/images/logo.png" alt="JC MotoDrive" onerror="this.style.display='none'">
      <p style="font-family:'Roboto Slab',serif;color:#fff;margin-top:.5rem;font-size:1.2rem;"><em style="color:var(--primary);font-style:normal;">JC</em> MotoDrive</p>
    </div>
    <h2><i class="fa fa-sign-in-alt" style="color:var(--primary);margin-right:.5rem;"></i>Welcome Back</h2>
    <p class="sub">Sign in to your account to continue</p>
    <?php if($error): ?><div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" autocomplete="off">
      <div class="form-group">
        <label for="email"><i class="fa fa-envelope"></i> Email Address</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
      </div>
      <div class="form-group">
        <label for="password"><i class="fa fa-lock"></i> Password</label>
        <div style="position:relative;">
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
          <button type="button" onclick="togglePass()" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;"><i class="fa fa-eye" id="eyeIcon"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 mt-2" style="justify-content:center;padding:.8rem;">
        <i class="fa fa-sign-in-alt"></i> Sign In
      </button>
    </form>
    <p style="text-align:center;margin-top:1.2rem;color:var(--muted);font-size:.9rem;">
      Don't have an account? <a href="/JCMOTODrive/register.php" style="color:var(--accent);">Register here</a>
    </p>
    <p style="text-align:center;margin-top:.5rem;font-size:.85rem;">
      <a href="/JCMOTODrive/index.php" style="color:var(--muted);"><i class="fa fa-arrow-left"></i> Back to Home</a>
    </p>
  </div>
</div>
<script>
function togglePass(){
  const p=document.getElementById('password');
  const i=document.getElementById('eyeIcon');
  if(p.type==='password'){p.type='text';i.classList.replace('fa-eye','fa-eye-slash');}
  else{p.type='password';i.classList.replace('fa-eye-slash','fa-eye');}
}
</script>
</body>
</html>
