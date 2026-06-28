<?php
require_once 'includes/mysqli_connect.php';
$bid = (int)($_GET['id'] ?? 0);
if (!$bid) { header('Location: /JCMOTODrive/brands.php'); exit; }
$br = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM brands WHERE brand_id=$bid AND is_active=1"));
if (!$br) { header('Location: /JCMOTODrive/brands.php'); exit; }
$page_title = htmlspecialchars($br['brand_name']);
require_once 'includes/header.php';

$type_filter = $_GET['type'] ?? '';
$where = "p.brand_id=$bid AND p.is_active=1";
if ($type_filter) $where .= " AND p.vehicle_type='".mysqli_real_escape_string($conn,$type_filter)."'";
$products = mysqli_query($conn,"SELECT p.*,b.brand_name FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE $where ORDER BY p.product_name");
$total = mysqli_num_rows($products);
?>
<div class="page-header">
  <div class="container" style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap;justify-content:center;">
    <img src="<?= brand_img($br['logo_path'],$br['brand_name']) ?>" alt="<?= htmlspecialchars($br['brand_name']) ?>" style="height:80px;object-fit:contain;border-radius:8px;background:var(--dark3);padding:.5rem;">
    <div>
      <h1><?= htmlspecialchars($br['brand_name']) ?> <span style="color:var(--primary);">Vehicles</span></h1>
      <p><?= htmlspecialchars($br['description'] ?? 'Premium ' . $br['brand_name'] . ' collection') ?></p>
      <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><a href="/JCMOTODrive/brands.php">Brands</a><span>/</span><span><?= htmlspecialchars($br['brand_name']) ?></span></div>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <!-- Filter bar -->
    <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:2rem;align-items:center;">
      <span style="color:var(--muted);font-size:.9rem;"><i class="fa fa-filter"></i> Filter:</span>
      <?php foreach(['','Car','Motorcycle','SUV','Truck','Other'] as $t): ?>
      <a href="?id=<?= $bid ?><?= $t?"&type=$t":'' ?>" class="btn btn-sm <?= $type_filter===$t?'btn-primary':'btn-outline' ?>"><?= $t?:'All' ?></a>
      <?php endforeach; ?>
      <span style="margin-left:auto;color:var(--muted);font-size:.85rem;"><?= $total ?> vehicle<?= $total!=1?'s':'' ?> found</span>
    </div>

    <?php if($total===0): ?>
    <div class="empty-state"><i class="fa fa-car"></i><h3>No vehicles found for this filter.</h3><a href="?id=<?= $bid ?>" class="btn btn-outline mt-2">Clear Filter</a></div>
    <?php else: ?>
    <div class="grid-4">
      <?php while($p=mysqli_fetch_assoc($products)): ?>
      <div class="product-card">
        <div class="card-img">
          <img src="<?= product_img($p['image_path'],strtolower($p['vehicle_type']),$p['product_name']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>">
          <?php if($p['is_featured']): ?><span class="card-badge"><i class="fa fa-star"></i> Featured</span><?php endif; ?>
          <?php if($p['stock_qty']<=0): ?><div class="stock-out">OUT OF STOCK</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div class="card-brand"><?= htmlspecialchars($p['brand_name']) ?> &middot; <?= htmlspecialchars($p['vehicle_type']) ?></div>
          <div class="card-title"><?= htmlspecialchars($p['product_name']) ?></div>
          <div class="card-price">&#8369;<?= number_format($p['price'],2) ?></div>
          <div class="card-actions">
            <a href="/JCMOTODrive/product.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-eye"></i> View</a>
            <?php if($logged_in && $p['stock_qty']>0): ?>
            <a href="/JCMOTODrive/cart_action.php?action=add&pid=<?= $p['product_id'] ?>&ref=brand&bid=<?= $bid ?>" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-cart-plus"></i> Add</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
