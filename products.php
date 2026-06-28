<?php
$page_title = 'All Vehicles';
require_once 'includes/header.php';

$search      = trim($_GET['q']    ?? '');
$brand_f     = (int)($_GET['brand'] ?? 0);
$type_f      = $_GET['type'] ?? '';
$sort        = $_GET['sort'] ?? 'newest';
$where       = "p.is_active=1";
if ($search)  $where .= " AND (p.product_name LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR b.brand_name LIKE '%".mysqli_real_escape_string($conn,$search)."%')";
if ($brand_f) $where .= " AND p.brand_id=$brand_f";
if ($type_f)  $where .= " AND p.vehicle_type='".mysqli_real_escape_string($conn,$type_f)."'";
$order = match($sort) { 'price_asc'=>'p.price ASC','price_desc'=>'p.price DESC','name'=>'p.product_name ASC', default=>'p.created_at DESC' };
$products = mysqli_query($conn,"SELECT p.*,b.brand_name FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE $where ORDER BY $order");
$total = mysqli_num_rows($products);
$all_brands = mysqli_query($conn,"SELECT brand_id,brand_name FROM brands WHERE is_active=1 ORDER BY brand_name");
?>
<div class="page-header">
  <div class="container">
    <h1><i class="fa fa-car" style="color:var(--primary);"></i> All Vehicles</h1>
    <p>Browse our complete luxury car &amp; motorcycle collection</p>
    <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><span>Vehicles</span></div>
  </div>
</div>

<section class="section">
  <div class="container">
    <!-- Search & Filter Bar -->
    <form method="GET" style="background:var(--dark2);border:1px solid var(--border);border-radius:var(--radius);padding:1.2rem;margin-bottom:2rem;display:flex;flex-wrap:wrap;gap:.8rem;align-items:flex-end;">
      <div style="flex:2;min-width:200px;">
        <label style="font-size:.8rem;color:var(--muted);display:block;margin-bottom:.3rem;"><i class="fa fa-search"></i> Search</label>
        <input type="text" name="q" class="form-control" placeholder="Search vehicles or brands..." value="<?= htmlspecialchars($search) ?>">
      </div>
      <div style="flex:1;min-width:140px;">
        <label style="font-size:.8rem;color:var(--muted);display:block;margin-bottom:.3rem;"><i class="fa fa-tags"></i> Brand</label>
        <select name="brand" class="form-control">
          <option value="">All Brands</option>
          <?php while($b=mysqli_fetch_assoc($all_brands)): ?>
          <option value="<?= $b['brand_id'] ?>" <?= $brand_f==$b['brand_id']?'selected':'' ?>><?= htmlspecialchars($b['brand_name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div style="flex:1;min-width:130px;">
        <label style="font-size:.8rem;color:var(--muted);display:block;margin-bottom:.3rem;"><i class="fa fa-car"></i> Type</label>
        <select name="type" class="form-control">
          <option value="">All Types</option>
          <?php foreach(['Car','Motorcycle','SUV','Truck','Other'] as $t): ?>
          <option value="<?= $t ?>" <?= $type_f===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="flex:1;min-width:130px;">
        <label style="font-size:.8rem;color:var(--muted);display:block;margin-bottom:.3rem;"><i class="fa fa-sort"></i> Sort By</label>
        <select name="sort" class="form-control">
          <option value="newest"     <?= $sort==='newest'    ?'selected':'' ?>>Newest</option>
          <option value="price_asc"  <?= $sort==='price_asc' ?'selected':'' ?>>Price: Low–High</option>
          <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High–Low</option>
          <option value="name"       <?= $sort==='name'      ?'selected':'' ?>>Name A–Z</option>
        </select>
      </div>
      <div style="display:flex;gap:.5rem;">
        <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
        <a href="/JCMOTODrive/products.php" class="btn btn-outline"><i class="fa fa-times"></i></a>
      </div>
    </form>

    <div style="color:var(--muted);font-size:.88rem;margin-bottom:1.2rem;">
      Showing <strong style="color:var(--accent);"><?= $total ?></strong> vehicle<?= $total!=1?'s':'' ?>
      <?= $search?" for &quot;<em style='color:#fff;'>".htmlspecialchars($search)."</em>&quot;":''; ?>
    </div>

    <?php if($total===0): ?>
    <div class="empty-state"><i class="fa fa-car"></i><h3>No vehicles found.</h3><a href="/JCMOTODrive/products.php" class="btn btn-outline mt-2">Clear Filters</a></div>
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
          <div class="card-brand"><?= htmlspecialchars($p['brand_name']) ?> &middot; <?= $p['vehicle_type'] ?></div>
          <div class="card-title"><?= htmlspecialchars($p['product_name']) ?></div>
          <div class="card-price">&#8369;<?= number_format($p['price'],2) ?></div>
          <div class="card-actions">
            <a href="/JCMOTODrive/product.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-eye"></i> View</a>
            <?php if($logged_in && $p['stock_qty']>0): ?>
            <a href="/JCMOTODrive/cart_action.php?action=add&pid=<?= $p['product_id'] ?>&ref=products" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-cart-plus"></i> Add</a>
            <?php elseif(!$logged_in): ?>
            <a href="/JCMOTODrive/login.php" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-sign-in-alt"></i> Login</a>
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
