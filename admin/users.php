<?php
$page_title = 'Customers';
require_once 'includes/header.php';

$msg = '';
$action = $_GET['action'] ?? '';
$uid = (int)($_GET['id'] ?? 0);

if ($action === 'toggle' && $uid) {
    mysqli_query($conn, "UPDATE users SET is_active = NOT is_active WHERE user_id=$uid AND role='customer'");
    header('Location: /JCMOTODrive/admin/users.php?msg=updated'); exit;
}

if (isset($_GET['msg']) && $_GET['msg'] === 'updated') {
    $msg = '<div class="alert alert-success">Customer status updated successfully.</div>';
}

$users = mysqli_query($conn, "SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.user_id) AS order_count FROM users u WHERE u.role='customer' ORDER BY u.created_at DESC");
?>

<div class="page-title">
  <h1>Customers</h1>
</div>

<?= $msg ?>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th class="text-center">Orders</th>
        <th>Joined</th>
        <th class="text-center">Status</th>
        <th class="text-center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($users)===0): ?>
      <tr><td colspan="8" class="text-center py-3">No customers found.</td></tr>
      <?php else: ?>
      <?php while($u = mysqli_fetch_assoc($users)): ?>
      <tr>
        <td><?= $u['user_id'] ?></td>
        <td><strong style="color:#fff;"><?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?></strong></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['phone'] ?? 'N/A') ?></td>
        <td class="text-center"><span class="badge badge-info"><?= $u['order_count'] ?></span></td>
        <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
        <td class="text-center">
          <?php if($u['is_active']): ?> <span class="badge badge-success">Active</span>
          <?php else: ?> <span class="badge badge-danger">Disabled</span> <?php endif; ?>
        </td>
        <td class="text-center">
          <?php if($u['is_active']): ?>
          <a href="?action=toggle&id=<?= $u['user_id'] ?>" class="btn btn-sm btn-outline" style="color:#e74c3c;border-color:#e74c3c;" data-confirm="Disable this customer account?"><i class="fa fa-ban"></i> Disable</a>
          <?php else: ?>
          <a href="?action=toggle&id=<?= $u['user_id'] ?>" class="btn btn-sm btn-success" data-confirm="Enable this customer account?"><i class="fa fa-check"></i> Enable</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once 'includes/footer.php'; ?>
