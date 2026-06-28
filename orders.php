<?php
$page_title = 'My Orders';
require_once 'includes/header.php';
if (!$logged_in) { header('Location: /JCMOTODrive/login.php'); exit; }
$uid = (int)$_SESSION['user_id'];
$success_order = (int)($_GET['success'] ?? 0);
$orders = mysqli_query($conn,"SELECT o.*,os.status_name,os.badge_color,pm.mode_name FROM orders o JOIN order_statuses os ON o.status_id=os.status_id JOIN payment_modes pm ON o.mode_id=pm.mode_id WHERE o.user_id=$uid ORDER BY o.ordered_at DESC");
?>
<div class="page-header">
  <div class="container">
    <h1><i class="fa fa-receipt" style="color:var(--primary);"></i> My Orders</h1>
    <p>Track your orders and view purchase history</p>
    <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><span>My Orders</span></div>
  </div>
</div>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <?php if($success_order): ?>
    <div class="alert alert-success" style="font-size:1rem;padding:1.2rem 1.5rem;">
      <i class="fa fa-check-circle fa-lg"></i>
      <strong> Order #<?= $success_order ?> placed successfully!</strong>
      Your order is now <strong>Pending</strong> and will be processed shortly. Thank you for choosing JC MotoDrive!
    </div>
    <?php endif; ?>

    <?php if(mysqli_num_rows($orders)===0): ?>
    <div class="empty-state">
      <i class="fa fa-receipt"></i>
      <h3>No orders yet</h3>
      <p style="color:var(--muted);">Once you place an order, it will appear here.</p>
      <a href="/JCMOTODrive/products.php" class="btn btn-primary mt-2"><i class="fa fa-car"></i> Shop Now</a>
    </div>
    <?php else: ?>
    <?php while($o=mysqli_fetch_assoc($orders)):
      $oi = mysqli_query($conn,"SELECT oi.*,p.product_name,p.image_path,p.vehicle_type FROM order_items oi JOIN products p ON oi.product_id=p.product_id WHERE oi.order_id={$o['order_id']}");
    ?>
    <div class="order-card">
      <div class="order-card-header">
        <div>
          <span style="font-size:.8rem;color:var(--muted);">ORDER</span>
          <strong style="color:#fff;display:block;font-size:1.05rem;">#<?= $o['order_id'] ?></strong>
        </div>
        <div style="text-align:center;">
          <span style="font-size:.8rem;color:var(--muted);">Date</span>
          <strong style="color:#fff;display:block;"><?= date('M d, Y',strtotime($o['ordered_at'])) ?></strong>
        </div>
        <div style="text-align:center;">
          <span style="font-size:.8rem;color:var(--muted);">Payment</span>
          <strong style="color:#fff;display:block;font-size:.9rem;"><?= htmlspecialchars($o['mode_name']) ?></strong>
        </div>
        <div style="text-align:center;">
          <span style="font-size:.8rem;color:var(--muted);">Total</span>
          <strong style="color:var(--accent);display:block;font-size:1.1rem;">&#8369;<?= number_format($o['total_amount'],2) ?></strong>
        </div>
        <div><span class="badge badge-<?= $o['badge_color'] ?>"><?= htmlspecialchars($o['status_name']) ?></span></div>
      </div>
      <div class="order-card-body">
        <!-- Status Timeline -->
        <div style="display:flex;gap:0;margin-bottom:1.2rem;overflow-x:auto;">
          <?php
          $steps=[1=>'Pending',2=>'Approved',5=>'Delivered'];
          $current_s = $o['status_id'];
          foreach($steps as $sid=>$sname):
            $done = ($current_s >= $sid) || ($current_s==2 && $sid<=2) || ($current_s==5);
            $icon = match($sid){1=>'fa-clock',2=>'fa-check',5=>'fa-truck'};
          ?>
          <div style="flex:1;text-align:center;min-width:80px;">
            <div style="width:36px;height:36px;border-radius:50%;margin:0 auto .4rem;display:flex;align-items:center;justify-content:center;background:<?= $done?'var(--primary)':'var(--dark3)' ?>;border:2px solid <?= $done?'var(--primary)':'var(--border)' ?>;">
              <i class="fa <?= $icon ?>" style="font-size:.8rem;color:#fff;"></i>
            </div>
            <div style="font-size:.72rem;color:<?= $done?'var(--accent)':'var(--muted)' ?>;"><?= $sname ?></div>
          </div>
          <?php if($sid!==5): ?><div style="flex:0 0 30px;display:flex;align-items:flex-start;padding-top:16px;"><div style="height:2px;width:100%;background:<?= $done?'var(--primary)':'var(--border)' ?>;"></div></div><?php endif; ?>
          <?php endforeach; ?>
        </div>

        <div class="order-items-mini">
          <?php while($it=mysqli_fetch_assoc($oi)): ?>
          <div class="order-item-mini">
            <div style="display:flex;align-items:center;gap:.7rem;">
              <img src="<?= product_img($it['image_path'],strtolower($it['vehicle_type']),$it['product_name']) ?>" style="width:40px;height:32px;object-fit:cover;border-radius:4px;">
              <span style="color:var(--text);"><?= htmlspecialchars($it['product_name']) ?></span>
            </div>
            <span>x<?= $it['quantity'] ?> &nbsp; <strong style="color:var(--accent);">&#8369;<?= number_format($it['unit_price']*$it['quantity'],2) ?></strong></span>
          </div>
          <?php endwhile; ?>
        </div>
        <?php if($o['shipping_addr']): ?>
        <div style="margin-top:.8rem;font-size:.83rem;color:var(--muted);"><i class="fa fa-map-marker-alt" style="color:var(--accent);margin-right:.4rem;"></i><?= htmlspecialchars($o['shipping_addr']) ?></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile; ?>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
