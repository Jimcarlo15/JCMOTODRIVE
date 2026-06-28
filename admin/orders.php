<?php
$page_title = 'Manage Orders';
require_once 'includes/header.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status_id'])) {
    $oid = (int)$_POST['order_id'];
    $sid = (int)$_POST['status_id'];
    mysqli_query($conn, "UPDATE orders SET status_id=$sid WHERE order_id=$oid");
    header('Location: /JCMOTODrive/admin/orders.php?msg=updated'); exit;
}

if (isset($_GET['msg']) && $_GET['msg'] === 'updated') {
    $msg = '<div class="alert alert-success">Order status updated successfully.</div>';
}

$status_filter = (int)($_GET['status'] ?? 0);
$where = '1';
if ($status_filter) $where = "o.status_id=$status_filter";

$orders = mysqli_query($conn, "SELECT o.*, u.first_name, u.last_name, u.email, u.phone, os.status_name, os.badge_color, pm.mode_name FROM orders o JOIN users u ON o.user_id=u.user_id JOIN order_statuses os ON o.status_id=os.status_id JOIN payment_modes pm ON o.mode_id=pm.mode_id WHERE $where ORDER BY o.ordered_at DESC");

$statuses = mysqli_query($conn, "SELECT * FROM order_statuses");
$status_list = []; while($s = mysqli_fetch_assoc($statuses)) $status_list[] = $s;
?>

<div class="page-title d-flex justify-between align-center">
  <div>
    <h1>Manage Orders</h1>
  </div>
</div>

<?= $msg ?>

<!-- Filter -->
<div class="mb-3" style="display:flex;gap:.5rem;align-items:center;">
  <span class="text-muted"><i class="fa fa-filter"></i> Filter Status:</span>
  <a href="?status=0" class="btn btn-sm <?= $status_filter===0?'btn-primary':'btn-outline' ?>">All</a>
  <?php foreach($status_list as $s): ?>
  <a href="?status=<?= $s['status_id'] ?>" class="btn btn-sm <?= $status_filter==$s['status_id']?'btn-primary':'btn-outline' ?>"><?= $s['status_name'] ?></a>
  <?php endforeach; ?>
</div>

<?php if(mysqli_num_rows($orders)===0): ?>
<div class="alert alert-info">No orders found matching the criteria.</div>
<?php else: ?>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Date</th>
        <th>Customer</th>
        <th>Payment</th>
        <th>Total</th>
        <th>Status</th>
        <th class="text-center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($o = mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td><strong style="color:#fff;">#<?= $o['order_id'] ?></strong></td>
        <td><?= date('M d, Y h:ia', strtotime($o['ordered_at'])) ?></td>
        <td>
          <strong style="color:#fff;"><?= htmlspecialchars($o['first_name'].' '.$o['last_name']) ?></strong><br>
          <span style="font-size:.7rem;color:var(--muted);"><i class="fa fa-envelope"></i> <?= htmlspecialchars($o['email']) ?></span>
        </td>
        <td><?= htmlspecialchars($o['mode_name']) ?></td>
        <td style="color:var(--accent);font-weight:600;">&#8369;<?= number_format($o['total_amount'], 2) ?></td>
        <td>
          <form method="POST" style="display:flex;gap:.5rem;align-items:center;">
            <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
            <select name="status_id" class="form-control" style="padding:.2rem .4rem;font-size:.8rem;width:auto;height:auto;" onchange="this.form.submit()">
              <?php foreach($status_list as $s): ?>
              <option value="<?= $s['status_id'] ?>" <?= $o['status_id']==$s['status_id']?'selected':'' ?>><?= $s['status_name'] ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </td>
        <td class="text-center">
          <button onclick="document.getElementById('modal-<?= $o['order_id'] ?>').style.display='flex'" class="btn btn-sm btn-outline"><i class="fa fa-eye"></i> Details</button>
        </td>
      </tr>

      <!-- Order Details Modal -->
      <div id="modal-<?= $o['order_id'] ?>" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:9999;align-items:center;justify-content:center;padding:1rem;">
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);width:100%;max-width:600px;max-height:90vh;overflow-y:auto;position:relative;">
          <div style="padding:1.5rem;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
            <h3 style="color:#fff;">Order #<?= $o['order_id'] ?> Details</h3>
            <button onclick="document.getElementById('modal-<?= $o['order_id'] ?>').style.display='none'" style="background:none;border:none;color:var(--muted);font-size:1.2rem;cursor:pointer;"><i class="fa fa-times"></i></button>
          </div>
          <div style="padding:1.5rem;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
              <div>
                <span class="text-muted" style="font-size:.8rem;display:block;margin-bottom:.2rem;">Customer Info</span>
                <strong style="color:#fff;"><?= htmlspecialchars($o['first_name'].' '.$o['last_name']) ?></strong><br>
                <span style="font-size:.85rem;color:var(--text);"><i class="fa fa-phone"></i> <?= htmlspecialchars($o['phone']??'N/A') ?></span><br>
                <span style="font-size:.85rem;color:var(--text);"><i class="fa fa-envelope"></i> <?= htmlspecialchars($o['email']) ?></span>
              </div>
              <div>
                <span class="text-muted" style="font-size:.8rem;display:block;margin-bottom:.2rem;">Shipping Address</span>
                <span style="font-size:.85rem;color:var(--text);"><?= nl2br(htmlspecialchars($o['shipping_addr'])) ?></span>
              </div>
            </div>
            <?php if($o['notes']): ?>
            <div style="margin-bottom:1.5rem;background:var(--dark2);padding:1rem;border-radius:8px;">
              <span class="text-muted" style="font-size:.8rem;display:block;margin-bottom:.2rem;">Customer Notes</span>
              <span style="font-size:.85rem;color:var(--accent);"><?= nl2br(htmlspecialchars($o['notes'])) ?></span>
            </div>
            <?php endif; ?>
            <h4 style="color:#fff;margin-bottom:1rem;border-bottom:1px solid var(--border);padding-bottom:.5rem;">Order Items</h4>
            <?php
            $oi = mysqli_query($conn,"SELECT oi.*, p.product_name, p.image_path, p.vehicle_type FROM order_items oi JOIN products p ON oi.product_id=p.product_id WHERE oi.order_id={$o['order_id']}");
            while($it = mysqli_fetch_assoc($oi)):
            ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);">
              <div style="display:flex;align-items:center;gap:1rem;">
                <img src="<?= admin_img($it['image_path'],$it['product_name']) ?>" style="width:50px;height:40px;object-fit:cover;border-radius:4px;">
                <div>
                  <div style="color:#fff;font-size:.9rem;"><?= htmlspecialchars($it['product_name']) ?></div>
                  <div style="color:var(--muted);font-size:.8rem;">x<?= $it['quantity'] ?> @ &#8369;<?= number_format($it['unit_price'],2) ?></div>
                </div>
              </div>
              <strong style="color:var(--accent);">&#8369;<?= number_format($it['quantity']*$it['unit_price'],2) ?></strong>
            </div>
            <?php endwhile; ?>
            <div style="text-align:right;margin-top:1rem;font-size:1.1rem;color:#fff;">
              Total: <strong style="color:var(--accent);">&#8369;<?= number_format($o['total_amount'],2) ?></strong>
            </div>
          </div>
        </div>
      </div>

      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
