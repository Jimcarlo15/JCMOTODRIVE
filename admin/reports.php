<?php
$page_title = 'Sales Reports';
require_once 'includes/header.php';

$filter = $_GET['filter'] ?? 'all';
$where = "o.status_id IN (2,5)"; // Only approved or delivered orders

if ($filter === 'today') $where .= " AND DATE(o.ordered_at) = CURDATE()";
elseif ($filter === 'month') $where .= " AND MONTH(o.ordered_at) = MONTH(CURDATE()) AND YEAR(o.ordered_at) = YEAR(CURDATE())";
elseif ($filter === 'year') $where .= " AND YEAR(o.ordered_at) = YEAR(CURDATE())";

$sales = mysqli_query($conn, "SELECT DATE(o.ordered_at) as date, SUM(o.total_amount) as total, COUNT(o.order_id) as orders FROM orders o WHERE $where GROUP BY DATE(o.ordered_at) ORDER BY DATE(o.ordered_at) DESC");
$tot_sales = 0; $tot_orders = 0;
$rows = []; while($r = mysqli_fetch_assoc($sales)){ $rows[] = $r; $tot_sales+=$r['total']; $tot_orders+=$r['orders']; }
?>

<div class="page-title d-flex justify-between align-center">
  <div>
    <h1>Sales Reports</h1>
  </div>
  <div>
    <button onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> Print</button>
  </div>
</div>

<div class="mb-3">
  <a href="?filter=all" class="btn btn-sm <?= $filter==='all'?'btn-primary':'btn-outline' ?>">All Time</a>
  <a href="?filter=today" class="btn btn-sm <?= $filter==='today'?'btn-primary':'btn-outline' ?>">Today</a>
  <a href="?filter=month" class="btn btn-sm <?= $filter==='month'?'btn-primary':'btn-outline' ?>">This Month</a>
  <a href="?filter=year" class="btn btn-sm <?= $filter==='year'?'btn-primary':'btn-outline' ?>">This Year</a>
</div>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon gold"><i class="fa fa-coins"></i></div>
    <div class="stat-info">
      <strong>&#8369;<?= number_format($tot_sales, 2) ?></strong>
      <span>Filtered Sales</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue"><i class="fa fa-receipt"></i></div>
    <div class="stat-info">
      <strong><?= $tot_orders ?></strong>
      <span>Filtered Orders</span>
    </div>
  </div>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>Date</th>
        <th>Total Orders</th>
        <th>Revenue</th>
      </tr>
    </thead>
    <tbody>
      <?php if(empty($rows)): ?>
      <tr><td colspan="3" class="text-center py-3">No sales data for this period.</td></tr>
      <?php else: ?>
      <?php foreach($rows as $r): ?>
      <tr>
        <td><strong><?= date('M d, Y', strtotime($r['date'])) ?></strong></td>
        <td><?= $r['orders'] ?></td>
        <td style="color:var(--accent);font-weight:600;">&#8369;<?= number_format($r['total'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<style>
@media print {
  .sidebar, .admin-topbar, .btn, .mb-3 { display: none !important; }
  .admin-main { margin: 0 !important; }
  body { background: #fff; color: #000; }
  .admin-table th, .admin-table td { color: #000 !important; border-color: #ddd !important; }
  .stat-card { border: 1px solid #ddd !important; }
  .stat-info strong { color: #000 !important; }
}
</style>

<?php require_once 'includes/footer.php'; ?>
