<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/mysqli_connect.php';
$logged_in = isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer';
$cart_count = 0;
if ($logged_in) {
    $uid = (int)$_SESSION['user_id'];
    $r = mysqli_query($conn, "SELECT SUM(ci.quantity) AS cnt FROM cart_items ci JOIN carts c ON ci.cart_id=c.cart_id WHERE c.user_id=$uid");
    $cart_count = (int)(mysqli_fetch_assoc($r)['cnt'] ?? 0);
}
$current_page = basename($_SERVER['PHP_SELF']);

// Helper: get product image src
function product_img($path, $type='car', $name='') {
    if ($path && str_starts_with($path, 'http')) return htmlspecialchars($path);
    $base = '/JCMOTODrive/';
    if ($path && file_exists($_SERVER['DOCUMENT_ROOT'].$base.$path)) {
        return $base . htmlspecialchars($path);
    }
    return '/JCMOTODrive/assets/images/placeholder.php?type='.urlencode($type).'&w=400&h=260&label='.urlencode($name);
}

// Helper: get brand logo src
function brand_img($path, $name='') {
    if ($path && str_starts_with($path, 'http')) return htmlspecialchars($path);
    $base = '/JCMOTODrive/';
    if ($path && file_exists($_SERVER['DOCUMENT_ROOT'].$base.$path)) {
        return $base . htmlspecialchars($path);
    }
    return '/JCMOTODrive/assets/images/placeholder.php?type=car&w=120&h=80&label='.urlencode($name);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="description" content="JC MotoDrive – Luxury Cars & Motorcycles. Two Wheels. Four Wheels. One Passion.">
<title><?= isset($page_title) ? htmlspecialchars($page_title).' | ' : '' ?>JC MotoDrive</title>
<link rel="stylesheet" href="/JCMOTODrive/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
  <a href="/JCMOTODrive/index.php" class="nav-logo">
    <img src="/JCMOTODrive/assets/images/logo.png" alt="JC MotoDrive Logo"
         onerror="this.src='/JCMOTODrive/assets/images/placeholder.php?type=car&w=54&h=54&label=JC'">
    <span><em>JC</em> MotoDrive</span>
  </a>
  <div class="nav-links">
    <a href="/JCMOTODrive/index.php"    class="<?= $current_page==='index.php'   ?'active':'' ?>"><i class="fa fa-home"></i> Home</a>
    <a href="/JCMOTODrive/brands.php"   class="<?= $current_page==='brands.php'  ?'active':'' ?>"><i class="fa fa-tags"></i> Brands</a>
    <a href="/JCMOTODrive/products.php" class="<?= $current_page==='products.php'?'active':'' ?>"><i class="fa fa-car"></i> Vehicles</a>
    <?php if($logged_in): ?>
    <a href="/JCMOTODrive/orders.php"   class="<?= $current_page==='orders.php'  ?'active':'' ?>"><i class="fa fa-receipt"></i> My Orders</a>
    <?php endif; ?>
  </div>
  <div class="nav-actions">
    <?php if($logged_in): ?>
      <a href="/JCMOTODrive/cart.php" class="btn btn-outline btn-sm" style="position:relative;">
        <i class="fa fa-shopping-cart"></i> Cart
        <?php if($cart_count>0): ?>
          <span style="position:absolute;top:-8px;right:-8px;background:var(--primary);color:#fff;border-radius:50%;width:18px;height:18px;font-size:.65rem;display:flex;align-items:center;justify-content:center;font-weight:700;"><?= $cart_count ?></span>
        <?php endif; ?>
      </a>
      <span style="color:var(--muted);font-size:.85rem;">Hi, <?= htmlspecialchars(explode(' ',$_SESSION['name'])[0]) ?></span>
      <a href="/JCMOTODrive/logout.php" class="btn btn-primary btn-sm"><i class="fa fa-sign-out-alt"></i> Logout</a>
    <?php else: ?>
      <a href="/JCMOTODrive/login.php"    class="btn btn-outline btn-sm"><i class="fa fa-sign-in-alt"></i> Login</a>
      <a href="/JCMOTODrive/register.php" class="btn btn-primary btn-sm"><i class="fa fa-user-plus"></i> Register</a>
    <?php endif; ?>
  </div>
</nav>
