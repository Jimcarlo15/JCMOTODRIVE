<?php
$page_title = 'All Brands';
require_once 'includes/header.php';
$brands = mysqli_query($conn, "SELECT b.*, COUNT(p.product_id) AS product_count FROM brands b LEFT JOIN products p ON b.brand_id=p.brand_id AND p.is_active=1 WHERE b.is_active=1 GROUP BY b.brand_id ORDER BY b.brand_name");
?>
<div class="page-header">
  <div class="container">
    <h1><i class="fa fa-tags" style="color:var(--primary);"></i> All Brands</h1>
    <p>Explore our full lineup of luxury vehicle brands</p>
    <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><span>Brands</span></div>
  </div>
</div>

<section class="section">
  <div class="container">
    <?php if(mysqli_num_rows($brands)===0): ?>
    <div class="empty-state"><i class="fa fa-tags"></i><h3>No brands available yet.</h3><a href="/JCMOTODrive/index.php" class="btn btn-primary mt-2">Back to Home</a></div>
    <?php else: ?>
    <div class="grid-4">
      <?php while($b=mysqli_fetch_assoc($brands)): ?>
      <a href="/JCMOTODrive/brand.php?id=<?= $b['brand_id'] ?>" style="text-decoration:none;">
        <div class="brand-card">
          <img src="<?= brand_img($b['logo_path'],$b['brand_name']) ?>" alt="<?= htmlspecialchars($b['brand_name']) ?>" style="height:80px;object-fit:contain;margin:0 auto 1rem;">
          <h3><?= htmlspecialchars($b['brand_name']) ?></h3>
          <span style="color:var(--accent);font-size:.8rem;"><?= htmlspecialchars($b['vehicle_type']) ?></span>
          <p style="color:var(--muted);font-size:.82rem;margin-top:.5rem;line-height:1.5;"><?= htmlspecialchars($b['description'] ?? '') ?></p>
          <div style="margin-top:.8rem;background:var(--dark3);border-radius:6px;padding:.4rem .8rem;display:inline-block;">
            <span style="color:var(--accent);font-weight:700;"><?= $b['product_count'] ?></span>
            <span style="color:var(--muted);font-size:.8rem;"> vehicle<?= $b['product_count']!=1?'s':'' ?></span>
          </div>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
