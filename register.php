<?php
session_start();
require_once 'includes/mysqli_connect.php';
if (isset($_SESSION['user_id'])) { header('Location: /JCMOTODrive/index.php'); exit; }
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $first  = trim($_POST['first_name'] ?? '');
    $last   = trim($_POST['last_name']  ?? '');
    $email  = trim($_POST['email']      ?? '');
    $phone  = trim($_POST['phone']      ?? '');
    $addr   = trim($_POST['address']    ?? '');
    $pass   = $_POST['password']        ?? '';
    $pass2  = $_POST['confirm_password']?? '';
    if (!$first||!$last||!$email||!$pass) { $error='Please fill in all required fields.'; }
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email address.'; }
    elseif (strlen($pass)<6) { $error='Password must be at least 6 characters.'; }
    elseif ($pass!==$pass2) { $error='Passwords do not match.'; }
    else {
        $chk=mysqli_prepare($conn,"SELECT user_id FROM users WHERE email=?");
        mysqli_stmt_bind_param($chk,'s',$email); mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if(mysqli_stmt_num_rows($chk)>0){ $error='Email already registered. Please login.'; }
        else {
            $role = ($_POST['role'] === 'admin') ? 'admin' : 'customer';
            $hash = password_hash($pass,PASSWORD_BCRYPT);
            $ins = mysqli_prepare($conn,"INSERT INTO users(first_name,last_name,email,password_hash,phone,address,role) VALUES(?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($ins,'sssssss',$first,$last,$email,$hash,$phone,$addr,$role);
            if(mysqli_stmt_execute($ins)){
                $success='Account created! <a href="/JCMOTODrive/login.php">Click here to login.</a>';
            } else { $error='Registration failed. Please try again.'; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Register | JC MotoDrive</title>
<link rel="stylesheet" href="/JCMOTODrive/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:radial-gradient(ellipse at center,#1a0808 0%,#0d0d0d 100%);padding:2rem;">
  <div class="form-box" style="max-width:520px;">
    <div class="form-logo">
      <img src="/JCMOTODrive/assets/images/logo.png" alt="JC MotoDrive" onerror="this.style.display='none'">
      <p style="font-family:'Roboto Slab',serif;color:#fff;margin-top:.5rem;font-size:1.2rem;"><em style="color:var(--primary);font-style:normal;">JC</em> MotoDrive</p>
    </div>
    <h2><i class="fa fa-user-plus" style="color:var(--primary);margin-right:.5rem;"></i>Create Account</h2>
    <p class="sub">Join JC MotoDrive — Two Wheels. Four Wheels. One Passion.</p>
    <?php if($error): ?><div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
    <?php if(!$success): ?>
    <form method="POST" autocomplete="off">
      <div class="form-row">
        <div class="form-group">
          <label>First Name <span style="color:var(--primary);">*</span></label>
          <input type="text" name="first_name" class="form-control" placeholder="Juan" required value="<?= htmlspecialchars($_POST['first_name']??'') ?>">
        </div>
        <div class="form-group">
          <label>Last Name <span style="color:var(--primary);">*</span></label>
          <input type="text" name="last_name" class="form-control" placeholder="Cruz" required value="<?= htmlspecialchars($_POST['last_name']??'') ?>">
        </div>
      </div>
      <div class="form-group">
        <label><i class="fa fa-envelope"></i> Email Address <span style="color:var(--primary);">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="juan@email.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
      </div>
      <div class="form-group">
        <label><i class="fa fa-phone"></i> Phone Number</label>
        <input type="text" name="phone" class="form-control" placeholder="+63 9XX XXX XXXX" value="<?= htmlspecialchars($_POST['phone']??'') ?>">
      </div>
      <div class="form-group">
        <label><i class="fa fa-map-marker-alt"></i> Delivery Address</label>
        <textarea name="address" class="form-control" rows="2" placeholder="Street, City, Province"><?= htmlspecialchars($_POST['address']??'') ?></textarea>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label><i class="fa fa-lock"></i> Password <span style="color:var(--primary);">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
        </div>
        <div class="form-group">
          <label><i class="fa fa-lock"></i> Confirm Password <span style="color:var(--primary);">*</span></label>
          <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
        </div>
      </div>
      <div class="form-group">
        <label><i class="fa fa-user-tag"></i> Account Type <span style="color:var(--primary);">*</span></label>
        <select name="role" class="form-control" required style="cursor:pointer;">
          <option value="customer">Customer (Buyer)</option>
          <option value="admin">Admin (Store Manager)</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary w-100 mt-2" style="justify-content:center;padding:.8rem;">
        <i class="fa fa-user-plus"></i> Create My Account
      </button>
    </form>
    <?php endif; ?>
    <p style="text-align:center;margin-top:1.2rem;color:var(--muted);font-size:.9rem;">
      Already have an account? <a href="/JCMOTODrive/login.php" style="color:var(--accent);">Sign in</a>
    </p>
    <p style="text-align:center;margin-top:.5rem;font-size:.85rem;">
      <a href="/JCMOTODrive/index.php" style="color:var(--muted);"><i class="fa fa-arrow-left"></i> Back to Home</a>
    </p>
  </div>
</div>
</body>
</html>
