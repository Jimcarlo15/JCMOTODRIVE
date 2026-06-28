<?php
$page_title = 'Add Admin Account';
require_once 'includes/header.php';

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    
    if (!$first || !$last || !$email || !$pass) {
        $error = 'All fields are required.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $chk = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email=?");
        mysqli_stmt_bind_param($chk, 's', $email);
        mysqli_stmt_execute($chk);
        mysqli_stmt_store_result($chk);
        if (mysqli_stmt_num_rows($chk) > 0) {
            $error = 'Email is already registered.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $ins = mysqli_prepare($conn, "INSERT INTO users(first_name, last_name, email, password_hash, role) VALUES(?, ?, ?, ?, 'admin')");
            mysqli_stmt_bind_param($ins, 'ssss', $first, $last, $email, $hash);
            if (mysqli_stmt_execute($ins)) {
                $success = 'Admin account created successfully.';
            } else {
                $error = 'Failed to create account.';
            }
        }
    }
}
?>

<div class="page-title">
  <h1>Add Admin Account</h1>
  <p>Create a new administrator account with full access to the back-office.</p>
</div>

<div class="form-card" style="max-width:500px;">
  <?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <form method="POST" autocomplete="off">
    <div class="form-row">
      <div class="form-group">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <label>Email Address</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary mt-2"><i class="fa fa-user-shield"></i> Create Admin</button>
  </form>
</div>

<?php require_once 'includes/footer.php'; ?>
