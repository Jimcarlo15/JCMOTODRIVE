<?php
$page_title = 'Home';
require_once 'includes/header.php';

$feat   = mysqli_query($conn, "SELECT p.*,b.brand_name FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE p.is_featured=1 AND p.is_active=1 LIMIT 8");
$brands = mysqli_query($conn, "SELECT * FROM brands WHERE is_active=1 ORDER BY brand_name");
$latest = mysqli_query($conn, "SELECT p.*,b.brand_name FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE p.is_active=1 ORDER BY p.created_at DESC LIMIT 8");

$total_products = (int)mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM products WHERE is_active=1"))['c'];
$total_brands   = (int)mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM brands  WHERE is_active=1"))['c'];
$total_orders   = (int)mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS c FROM orders"))['c'];
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge"><i class="fa fa-star"></i> &nbsp;Premium Luxury Vehicles</div>
    <h1>Drive Your <span>Dream</span><br>Own the Road</h1>
    <p>Discover our exclusive collection of luxury cars and high-performance motorcycles.<br>
       <small style="color:var(--accent);">Service · Repair · Upgrade · Performance — Est. 2024</small></p>
    <div class="hero-btns">
      <a href="/JCMOTODrive/products.php" class="btn btn-primary"><i class="fa fa-car"></i> Browse Vehicles</a>
      <a href="/JCMOTODrive/brands.php"   class="btn btn-outline"><i class="fa fa-tags"></i> View Brands</a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><strong><?= $total_products ?>+</strong><span>Vehicles</span></div>
      <div class="hero-stat"><strong><?= $total_brands ?>+</strong><span>Brands</span></div>
      <div class="hero-stat"><strong><?= $total_orders ?>+</strong><span>Orders</span></div>
      <div class="hero-stat"><strong>2024</strong><span>Est.</span></div>
    </div>
  </div>
</section>

<!-- BRANDS -->
<section class="section" style="background:var(--dark2);">
  <div class="container">
    <div class="section-header">
      <h2>Shop by <span>Brand</span></h2>
      <div class="divider"></div>
      <p>Explore vehicles from the world's most iconic manufacturers</p>
    </div>
    <div class="grid-4">
      <?php while($b=mysqli_fetch_assoc($brands)): ?>
      <a href="/JCMOTODrive/brand.php?id=<?= $b['brand_id'] ?>" style="text-decoration:none;">
        <div class="brand-card">
          <div class="brand-img-wrap">
            <img src="<?= brand_img($b['logo_path'], $b['brand_name']) ?>" alt="<?= htmlspecialchars($b['brand_name']) ?>">
          </div>
          <div class="brand-info">
            <h3><?= htmlspecialchars($b['brand_name']) ?></h3>
            <span><?= htmlspecialchars($b['vehicle_type']) ?></span>
          </div>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
    <div class="text-center mt-3">
      <a href="/JCMOTODrive/brands.php" class="btn btn-outline">View All Brands <i class="fa fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- FEATURED -->
<?php if(mysqli_num_rows($feat)>0): ?>
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Featured <span>Vehicles</span></h2>
      <div class="divider"></div>
      <p>Hand-picked luxury machines just for you</p>
    </div>
    <div class="grid-4">
      <?php while($p=mysqli_fetch_assoc($feat)): ?>
      <div class="product-card">
        <div class="card-img">
          <img src="<?= product_img($p['image_path'], strtolower($p['vehicle_type']), $p['product_name']) ?>"
               alt="<?= htmlspecialchars($p['product_name']) ?>">
          <span class="card-badge"><i class="fa fa-star"></i> Featured</span>
          <?php if($p['stock_qty']<=0): ?><div class="stock-out">OUT OF STOCK</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div class="card-brand"><?= htmlspecialchars($p['brand_name']) ?></div>
          <div class="card-title"><?= htmlspecialchars($p['product_name']) ?></div>
          <div class="card-price">&#8369;<?= number_format($p['price'],2) ?></div>
          <div class="card-actions">
            <a href="/JCMOTODrive/product.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-eye"></i> View</a>
            <?php if($logged_in && $p['stock_qty']>0): ?>
            <a href="/JCMOTODrive/cart_action.php?action=add&pid=<?= $p['product_id'] ?>&ref=index" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-cart-plus"></i> Add</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- LATEST -->
<section class="section" style="background:var(--dark2);">
  <div class="container">
    <div class="section-header">
      <h2>Latest <span>Arrivals</span></h2>
      <div class="divider"></div>
      <p>Fresh additions to our premium collection</p>
    </div>
    <div class="grid-4">
      <?php while($p=mysqli_fetch_assoc($latest)): ?>
      <div class="product-card">
        <div class="card-img">
          <img src="<?= product_img($p['image_path'], strtolower($p['vehicle_type']), $p['product_name']) ?>"
               alt="<?= htmlspecialchars($p['product_name']) ?>">
          <?php if($p['stock_qty']<=0): ?><div class="stock-out">OUT OF STOCK</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div class="card-brand"><?= htmlspecialchars($p['brand_name']) ?></div>
          <div class="card-title"><?= htmlspecialchars($p['product_name']) ?></div>
          <div class="card-price">&#8369;<?= number_format($p['price'],2) ?></div>
          <div class="card-actions">
            <a href="/JCMOTODrive/product.php?id=<?= $p['product_id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-eye"></i> View</a>
            <?php if($logged_in && $p['stock_qty']>0): ?>
            <a href="/JCMOTODrive/cart_action.php?action=add&pid=<?= $p['product_id'] ?>&ref=index" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;"><i class="fa fa-cart-plus"></i> Add</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
    <div class="text-center mt-3">
      <a href="/JCMOTODrive/products.php" class="btn btn-gold"><i class="fa fa-th-large"></i> View All Vehicles</a>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <h2>Why Choose <span>JC MotoDrive</span></h2>
      <div class="divider"></div>
    </div>
    <div class="grid-4">
      <?php $features=[
        ['fa-shield-alt','Trusted Quality','Every vehicle is verified and quality-checked before listing.'],
        ['fa-tags','Best Prices','Competitive pricing on all luxury cars and motorcycles.'],
        ['fa-truck','Fast Delivery','Reliable delivery nationwide with real-time order tracking.'],
        ['fa-headset','24/7 Support','Our team is always ready to assist you anytime.']
      ]; foreach($features as $f): ?>
      <div class="feature-card">
        <div class="feature-icon"><i class="fa <?= $f[0] ?>"></i></div>
        <h3><?= $f[1] ?></h3>
        <span><?= $f[2] ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
