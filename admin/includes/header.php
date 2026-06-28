<?php
if (session_status()===PHP_SESSION_NONE) session_start();
require_once dirname(__DIR__).'/includes/mysqli_connect.php';
if (!isset($_SESSION['user_id'])||$_SESSION['role']!=='admin') {
    header('Location: /JCMOTODrive/admin/login.php'); exit;
}
$admin_name = $_SESSION['name'] ?? 'Admin';
$current_page = basename($_SERVER['PHP_SELF']);

function admin_img($path,$name=''){
    if($path && str_starts_with($path, 'http')) return htmlspecialchars($path);
    $base='/JCMOTODrive/';
    if($path && file_exists($_SERVER['DOCUMENT_ROOT'].$base.$path)) return $base.htmlspecialchars($path);
    return '/JCMOTODrive/assets/images/placeholder.php?type=car&w=80&h=60&label='.urlencode($name);
}
// Pending orders count for badge
global $conn;
$pending_count=(int)(mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders WHERE status_id=1"))['c']??0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= isset($page_title)?htmlspecialchars($page_title).' | ':'' ?>JC MotoDrive Admin</title>
<link rel="stylesheet" href="/JCMOTODrive/admin/assets/css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <img src="/JCMOTODrive/assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
    <span><em>JC</em> Admin</span>
  </div>

  <div class="sidebar-label">Main</div>
  <ul class="sidebar-nav">
    <li><a href="/JCMOTODrive/admin/dashboard.php" class="<?=$current_page==='dashboard.php'?'active':''?>"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
  </ul>

  <div class="sidebar-label">Catalog</div>
  <ul class="sidebar-nav">
    <li><a href="/JCMOTODrive/admin/brands.php" class="<?=$current_page==='brands.php'?'active':''?>"><i class="fa fa-tags"></i> Brands</a></li>
    <li><a href="/JCMOTODrive/admin/products.php" class="<?=$current_page==='products.php'?'active':''?>"><i class="fa fa-car"></i> Products</a></li>
  </ul>

  <div class="sidebar-label">Sales</div>
  <ul class="sidebar-nav">
    <li><a href="/JCMOTODrive/admin/orders.php" class="<?=$current_page==='orders.php'?'active':''?>">
      <i class="fa fa-receipt"></i> Orders
      <?php if($pending_count>0):?><span class="nav-badge"><?=$pending_count?></span><?php endif;?>
    </a></li>
    <li><a href="/JCMOTODrive/admin/users.php" class="<?=$current_page==='users.php'?'active':''?>"><i class="fa fa-users"></i> Customers</a></li>
    <li><a href="/JCMOTODrive/admin/reports.php" class="<?=$current_page==='reports.php'?'active':''?>"><i class="fa fa-chart-bar"></i> Reports</a></li>
  </ul>

  <div class="sidebar-label">System</div>
  <ul class="sidebar-nav">
    <li><a href="/JCMOTODrive/admin/register.php" class="<?=$current_page==='register.php'?'active':''?>"><i class="fa fa-user-shield"></i> Add Admin</a></li>
    <li><a href="/JCMOTODrive/index.php" target="_blank"><i class="fa fa-external-link-alt"></i> View Store</a></li>
  </ul>

  <div class="sidebar-footer">
    <a href="/JCMOTODrive/admin/logout.php"><i class="fa fa-sign-out-alt"></i> Logout (<?=htmlspecialchars(explode(' ',$admin_name)[0])?>)</a>
  </div>
</aside>

<!-- MAIN -->
<div class="admin-main">
<div class="admin-topbar">
  <div style="display:flex;align-items:center;gap:.8rem;">
    <button onclick="document.getElementById('sidebar').classList.toggle('open')" style="display:none;background:none;border:none;color:#fff;font-size:1.2rem;cursor:pointer;" id="menuBtn"><i class="fa fa-bars"></i></button>
    <h2><?= isset($page_title)?htmlspecialchars($page_title):'Dashboard' ?></h2>
  </div>
  <div class="topbar-right">
    <span style="color:var(--muted);font-size:.85rem;"><i class="fa fa-user-shield" style="color:var(--accent);"></i> <?=htmlspecialchars($admin_name)?></span>
    <a href="/JCMOTODrive/admin/logout.php" class="btn btn-danger btn-sm"><i class="fa fa-sign-out-alt"></i> Logout</a>
  </div>
</div>
<div class="admin-body">
