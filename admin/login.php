<?php
session_start();
require_once 'includes/mysqli_connect.php';

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: /JCMOTODrive/admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($email && $pass) {
        $stmt = mysqli_prepare($conn, "SELECT user_id, first_name, last_name, password_hash, role, is_active FROM users WHERE email=? AND role='admin'");
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($res);

        if ($user && $user['is_active'] && password_verify($pass, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['role']    = $user['role'];
            header('Location: /JCMOTODrive/admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid admin credentials or account disabled.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login | JC MotoDrive</title>
<link rel="stylesheet" href="/JCMOTODrive/admin/assets/css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:radial-gradient(circle at center, #1a1a1a 0%, #0d0d0d 100%); margin:0; padding:1rem; }
.login-box { background:var(--card); border:1px solid var(--border); border-radius:var(--radius); padding:2.5rem; width:100%; max-width:400px; box-shadow:var(--shadow); }
.login-header { text-align:center; margin-bottom:2rem; }
.login-header img { height:70px; width:70px; border-radius:50%; border:2px solid var(--primary); margin-bottom:1rem; }
.login-header h2 { font-family:'Roboto Slab', serif; color:#fff; font-size:1.4rem; }
.login-header h2 em { color:var(--primary); font-style:normal; }
.login-header p { color:var(--muted); font-size:.9rem; margin-top:.3rem; text-transform:uppercase; letter-spacing:1px; font-weight:600; }
</style>
</head>
<body>

<div class="login-box">
  <div class="login-header">
    <img src="/JCMOTODrive/assets/images/logo.png" alt="JC MotoDrive" onerror="this.style.display='none'">
    <h2><em>JC</em> MotoDrive</h2>
    <p>Admin Portal</p>
  </div>

  <?php if($error): ?><div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="form-group">
      <label><i class="fa fa-envelope"></i> Email Address</label>
      <input type="email" name="email" class="form-control" placeholder="admin@jcmotodrive.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
    </div>
    <div class="form-group">
      <label><i class="fa fa-lock"></i> Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100 mt-2" style="justify-content:center; padding:.8rem; font-size:1rem;">
      <i class="fa fa-sign-in-alt"></i> Login to Workspace
    </button>
  </form>
  
  <div style="text-align:center; margin-top:1.5rem;">
    <a href="/JCMOTODrive/index.php" style="color:var(--muted); font-size:.85rem;"><i class="fa fa-external-link-alt"></i> Return to Storefront</a>
  </div>
</div>

</body>
</html>
