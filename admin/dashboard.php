<?php
$page_title = 'Dashboard Overview';
require_once 'includes/header.php';

// Stats
$tot_sales = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) AS s FROM orders WHERE status_id IN (2,5)"))['s'] ?? 0;
$tot_orders = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders"))['c'];
$tot_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM users WHERE role='customer'"))['c'];
$tot_products = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM products"))['c'];

// Recent Orders
$recent = mysqli_query($conn,"SELECT o.order_id, o.ordered_at, o.total_amount, u.first_name, u.last_name, os.status_name, os.badge_color FROM orders o JOIN users u ON o.user_id=u.user_id JOIN order_statuses os ON o.status_id=os.status_id ORDER BY o.ordered_at DESC LIMIT 6");

// Top Brands
$top_brands = mysqli_query($conn,"SELECT b.brand_name, COUNT(oi.product_id) AS sold FROM order_items oi JOIN products p ON oi.product_id=p.product_id JOIN brands b ON p.brand_id=b.brand_id GROUP BY b.brand_id ORDER BY sold DESC LIMIT 4");
?>

<div class="page-title">
  <h1>Dashboard Overview</h1>
  <p>Welcome back, <?= htmlspecialchars(explode(' ', $admin_name)[0]) ?>. Here's what's happening today.</p>
</div>

<!-- STATS -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon gold"><i class="fa fa-coins"></i></div>
    <div class="stat-info">
      <strong>&#8369;<?= number_format($tot_sales, 2) ?></strong>
      <span>Total Sales</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><i class="fa fa-shopping-bag"></i></div>
    <div class="stat-info">
      <strong><?= number_format($tot_orders) ?></strong>
      <span>Total Orders</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green"><i class="fa fa-users"></i></div>
    <div class="stat-info">
      <strong><?= number_format($tot_users) ?></strong>
      <span>Customers</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red"><i class="fa fa-car"></i></div>
    <div class="stat-info">
      <strong><?= number_format($tot_products) ?></strong>
      <span>Vehicles</span>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
  
  <!-- RECENT ORDERS -->
  <div class="admin-table-wrap">
    <div class="admin-table-header">
      <h3>Recent Orders</h3>
      <a href="/JCMOTODrive/admin/orders.php" class="btn btn-outline btn-sm">View All</a>
    </div>
    <table class="admin-table">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Date</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if(mysqli_num_rows($recent)===0): ?>
        <tr><td colspan="5" class="text-center text-muted py-3">No orders found.</td></tr>
        <?php else: ?>
        <?php while($o=mysqli_fetch_assoc($recent)): ?>
        <tr>
          <td><strong style="color:#fff;">#<?= $o['order_id'] ?></strong></td>
          <td><?= htmlspecialchars($o['first_name'].' '.$o['last_name']) ?></td>
          <td><?= date('M d, Y', strtotime($o['ordered_at'])) ?></td>
          <td style="color:var(--accent);font-weight:600;">&#8369;<?= number_format($o['total_amount'],2) ?></td>
          <td><span class="badge badge-<?= $o['badge_color'] ?>"><?= $o['status_name'] ?></span></td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- TOP BRANDS -->
  <div class="admin-table-wrap">
    <div class="admin-table-header">
      <h3>Top Selling Brands</h3>
    </div>
    <div style="padding:1.2rem;">
      <?php if(mysqli_num_rows($top_brands)===0): ?>
        <p class="text-muted text-center py-2">No sales data yet.</p>
      <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:1rem;">
          <?php $i=1; while($tb=mysqli_fetch_assoc($top_brands)): ?>
          <div style="display:flex;justify-content:space-between;align-items:center;background:var(--dark2);padding:.8rem;border-radius:8px;border:1px solid var(--border);">
            <div style="display:flex;align-items:center;gap:.8rem;">
              <div style="width:28px;height:28px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:.85rem;"><?= $i++ ?></div>
              <strong style="color:#fff;"><?= htmlspecialchars($tb['brand_name']) ?></strong>
            </div>
            <div style="font-size:.85rem;color:var(--muted);">
              <strong style="color:var(--accent);"><?= $tb['sold'] ?></strong> sold
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<?php require_once 'includes/footer.php'; ?>
