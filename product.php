<?php
require_once 'includes/mysqli_connect.php';
$pid = (int)($_GET['id'] ?? 0);
if (!$pid) { header('Location: /JCMOTODrive/products.php'); exit; }
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT p.*,b.brand_name,b.brand_id FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE p.product_id=$pid AND p.is_active=1"));
if (!$p) { header('Location: /JCMOTODrive/products.php'); exit; }
$page_title = htmlspecialchars($p['product_name']);

// Reviews
$reviews = mysqli_query($conn,"SELECT r.*,u.first_name,u.last_name FROM product_reviews r JOIN users u ON r.user_id=u.user_id WHERE r.product_id=$pid ORDER BY r.created_at DESC");
$avg_r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT AVG(rating) AS avg_r, COUNT(*) AS cnt FROM product_reviews WHERE product_id=$pid"));

// Handle review submit
$rev_msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit_review'])) {
    if (!$logged_in) { header('Location: /JCMOTODrive/login.php'); exit; }
    $rating = max(1,min(5,(int)($_POST['rating']??5)));
    $review = trim(mysqli_real_escape_string($conn,$_POST['review']??''));
    $uid = (int)$_SESSION['user_id'];
    mysqli_query($conn,"INSERT INTO product_reviews(product_id,user_id,rating,review) VALUES($pid,$uid,$rating,'$review') ON DUPLICATE KEY UPDATE rating=$rating,review='$review',created_at=NOW()");
    header("Location: /JCMOTODrive/product.php?id=$pid&reviewed=1"); exit;
}
require_once 'includes/header.php';
?>
<div class="page-header" style="text-align:left;padding:2rem;">
  <div class="container">
    <div class="breadcrumb" style="justify-content:flex-start;">
      <a href="/JCMOTODrive/index.php">Home</a><span>/</span>
      <a href="/JCMOTODrive/brand.php?id=<?= $p['brand_id'] ?>"><?= htmlspecialchars($p['brand_name']) ?></a><span>/</span>
      <span><?= htmlspecialchars($p['product_name']) ?></span>
    </div>
  </div>
</div>

<section class="section" style="padding-top:1rem;">
  <div class="container">
    <?php if(isset($_GET['reviewed'])): ?>
    <div class="alert alert-success"><i class="fa fa-check-circle"></i> Your review has been submitted!</div>
    <?php endif; ?>
    <div class="product-detail-grid">
      <!-- IMAGE -->
      <div>
        <div class="product-img-wrap">
          <img src="<?= product_img($p['image_path'],strtolower($p['vehicle_type']),$p['product_name']) ?>" alt="<?= htmlspecialchars($p['product_name']) ?>" style="width:100%;height:440px;object-fit:cover;">
        </div>
        <!-- Stars rating display -->
        <div style="margin-top:1rem;background:var(--dark2);border:1px solid var(--border);border-radius:8px;padding:1rem;display:flex;gap:1rem;align-items:center;">
          <div style="font-size:1.8rem;color:var(--accent);">
            <?php $ar=round($avg_r['avg_r']??0); for($i=1;$i<=5;$i++) echo $i<=$ar?'★':'☆'; ?>
          </div>
          <div>
            <div style="color:#fff;font-weight:700;"><?= number_format($avg_r['avg_r']??0,1) ?>/5</div>
            <div style="color:var(--muted);font-size:.82rem;"><?= $avg_r['cnt'] ?> review<?= $avg_r['cnt']!=1?'s':'' ?></div>
          </div>
        </div>
      </div>

      <!-- INFO -->
      <div class="product-info">
        <div class="brand-tag"><i class="fa fa-tags"></i> <?= htmlspecialchars($p['brand_name']) ?> &middot; <?= $p['vehicle_type'] ?></div>
        <h1><?= htmlspecialchars($p['product_name']) ?></h1>
        <div class="product-price">&#8369;<?= number_format($p['price'],2) ?></div>

        <p class="product-desc"><?= nl2br(htmlspecialchars($p['description'] ?? 'Premium luxury vehicle from JC MotoDrive.')) ?></p>

        <?php if($p['specs']): ?>
        <div class="specs-box">
          <h4><i class="fa fa-list-ul"></i> Specifications</h4>
          <p><?= nl2br(htmlspecialchars($p['specs'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Stock -->
        <div style="margin-bottom:1.2rem;">
          <?php if($p['stock_qty']>0): ?>
          <span style="color:#27ae60;font-weight:600;"><i class="fa fa-check-circle"></i> In Stock (<?= $p['stock_qty'] ?> available)</span>
          <?php else: ?>
          <span style="color:var(--primary);font-weight:600;"><i class="fa fa-times-circle"></i> Out of Stock</span>
          <?php endif; ?>
        </div>

        <?php if($logged_in && $p['stock_qty']>0): ?>
        <form action="/JCMOTODrive/cart_action.php" method="POST">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="pid" value="<?= $pid ?>">
          <input type="hidden" name="ref" value="product">
          <div class="qty-control">
            <label>Quantity:</label>
            <div class="qty-input">
              <button type="button" class="qty-btn-minus">−</button>
              <input type="number" name="qty" class="qty-val" value="1" min="1" max="<?= $p['stock_qty'] ?>">
              <button type="button" class="qty-btn-plus">+</button>
            </div>
          </div>
          <div style="display:flex;gap:.8rem;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;padding:.8rem;">
              <i class="fa fa-cart-plus"></i> Add to Cart
            </button>
            <a href="/JCMOTODrive/cart.php" class="btn btn-outline" style="flex:1;justify-content:center;padding:.8rem;">
              <i class="fa fa-shopping-cart"></i> View Cart
            </a>
          </div>
        </form>
        <?php elseif(!$logged_in): ?>
        <a href="/JCMOTODrive/login.php" class="btn btn-primary w-100" style="justify-content:center;padding:.9rem;">
          <i class="fa fa-sign-in-alt"></i> Login to Add to Cart
        </a>
        <?php else: ?>
        <button class="btn btn-outline w-100" disabled style="justify-content:center;opacity:.5;">Out of Stock</button>
        <?php endif; ?>

        <div style="margin-top:1.5rem;padding:1rem;background:var(--dark2);border-radius:8px;border:1px solid var(--border);font-size:.85rem;color:var(--muted);">
          <i class="fa fa-shield-alt" style="color:var(--accent);"></i> Secure transaction &nbsp;|&nbsp;
          <i class="fa fa-undo" style="color:var(--accent);"></i> Easy returns &nbsp;|&nbsp;
          <i class="fa fa-truck" style="color:var(--accent);"></i> Nationwide delivery
        </div>
      </div>
    </div>

    <!-- REVIEWS -->
    <div style="margin-top:3rem;">
      <h2 style="color:#fff;margin-bottom:1.5rem;"><i class="fa fa-star" style="color:var(--accent);"></i> Customer Reviews</h2>
      <?php if($logged_in): ?>
      <div style="background:var(--dark2);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;margin-bottom:2rem;">
        <h4 style="color:var(--accent);margin-bottom:1rem;">Leave a Review</h4>
        <form method="POST">
          <div class="form-group">
            <label>Rating</label>
            <select name="rating" class="form-control" style="max-width:150px;">
              <?php for($i=5;$i>=1;$i--): ?>
              <option value="<?= $i ?>"><?= str_repeat('★',$i) ?> (<?= $i ?>)</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Your Review</label>
            <textarea name="review" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
          </div>
          <button type="submit" name="submit_review" class="btn btn-primary"><i class="fa fa-paper-plane"></i> Submit Review</button>
        </form>
      </div>
      <?php endif; ?>

      <?php if(mysqli_num_rows($reviews)===0): ?>
      <p style="color:var(--muted);text-align:center;padding:2rem;">No reviews yet. Be the first to review this vehicle!</p>
      <?php else: ?>
      <?php while($rv=mysqli_fetch_assoc($reviews)): ?>
      <div style="background:var(--card);border:1px solid var(--border);border-radius:8px;padding:1.2rem;margin-bottom:.8rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
          <strong style="color:#fff;"><?= htmlspecialchars($rv['first_name'].' '.$rv['last_name']) ?></strong>
          <span style="color:var(--accent);font-size:1rem;"><?= str_repeat('★',(int)$rv['rating']) ?><?= str_repeat('☆',5-(int)$rv['rating']) ?></span>
        </div>
        <p style="color:var(--muted);font-size:.9rem;"><?= nl2br(htmlspecialchars($rv['review']??'')) ?></p>
        <small style="color:var(--border);"><?= date('M d, Y',strtotime($rv['created_at'])) ?></small>
      </div>
      <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
