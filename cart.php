<?php
$page_title = 'Shopping Cart';
require_once 'includes/header.php';
if (!$logged_in) { header('Location: /JCMOTODrive/login.php'); exit; }
$uid = (int)$_SESSION['user_id'];

$cart = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_id FROM carts WHERE user_id=$uid"));
if (!$cart) {
    mysqli_query($conn,"INSERT INTO carts(user_id) VALUES($uid)");
    $cart = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_id FROM carts WHERE user_id=$uid"));
}
$cart_id = (int)$cart['cart_id'];
$items = mysqli_query($conn,"SELECT ci.*,p.product_name,p.price,p.image_path,p.vehicle_type,p.stock_qty,b.brand_name FROM cart_items ci JOIN products p ON ci.product_id=p.product_id JOIN brands b ON p.brand_id=b.brand_id WHERE ci.cart_id=$cart_id");
$subtotal = 0; $rows = [];
while($r=mysqli_fetch_assoc($items)){ $rows[]=$r; $subtotal += $r['price']*$r['quantity']; }
$msg = $_GET['msg'] ?? '';
?>
<div class="page-header">
  <div class="container">
    <h1><i class="fa fa-shopping-cart" style="color:var(--primary);"></i> Shopping Cart</h1>
    <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><span>Cart</span></div>
  </div>
</div>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <?php if($msg==='added'): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> Item added to cart!</div><?php endif; ?>
    <?php if($msg==='removed'): ?><div class="alert alert-danger"><i class="fa fa-trash"></i> Item removed from cart.</div><?php endif; ?>
    <?php if(empty($rows)): ?>
    <div class="empty-state">
      <i class="fa fa-shopping-cart"></i>
      <h3>Your cart is empty</h3>
      <p style="color:var(--muted);">Browse our vehicles and add something amazing!</p>
      <a href="/JCMOTODrive/products.php" class="btn btn-primary mt-2"><i class="fa fa-car"></i> Browse Vehicles</a>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:1fr 340px;gap:2rem;align-items:start;">
      <!-- Cart Items -->
      <div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;">
          <table class="cart-table" style="width:100%;">
            <thead>
              <tr>
                <th style="padding:1rem 1.2rem;">Vehicle</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($rows as $it): ?>
              <tr>
                <td style="padding:1rem 1.2rem;">
                  <div class="cart-product">
                    <img src="<?= product_img($it['image_path'],strtolower($it['vehicle_type']),$it['product_name']) ?>" alt="<?= htmlspecialchars($it['product_name']) ?>" style="width:70px;height:55px;object-fit:cover;border-radius:6px;">
                    <div>
                      <h4 style="font-size:.95rem;color:#fff;margin-bottom:.2rem;"><?= htmlspecialchars($it['product_name']) ?></h4>
                      <span style="font-size:.8rem;color:var(--muted);"><?= htmlspecialchars($it['brand_name']) ?></span>
                    </div>
                  </div>
                </td>
                <td style="color:var(--accent);font-weight:600;">&#8369;<?= number_format($it['price'],2) ?></td>
                <td>
                  <form action="/JCMOTODrive/cart_action.php" method="POST" style="display:inline-flex;align-items:center;gap:.4rem;">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="cart_item_id" value="<?= $it['cart_item_id'] ?>">
                    <input type="number" name="qty" value="<?= $it['quantity'] ?>" min="1" max="<?= $it['stock_qty'] ?>" style="width:60px;background:var(--dark2);border:1px solid var(--border);color:#fff;border-radius:6px;padding:.3rem .5rem;text-align:center;">
                    <button type="submit" class="btn btn-sm btn-outline" title="Update"><i class="fa fa-sync-alt"></i></button>
                  </form>
                </td>
                <td style="color:#fff;font-weight:700;">&#8369;<?= number_format($it['price']*$it['quantity'],2) ?></td>
                <td>
                  <a href="/JCMOTODrive/cart_action.php?action=remove&cid=<?= $it['cart_item_id'] ?>" class="btn btn-sm" style="background:rgba(192,57,43,.15);color:var(--primary);border:1px solid rgba(192,57,43,.3);" onclick="return confirm('Remove this item?')"><i class="fa fa-trash"></i></a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div style="margin-top:1rem;display:flex;gap:.8rem;flex-wrap:wrap;">
          <a href="/JCMOTODrive/products.php" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> Continue Shopping</a>
          <a href="/JCMOTODrive/cart_action.php?action=clear" class="btn btn-sm" style="background:rgba(192,57,43,.1);color:var(--primary);border:1px solid rgba(192,57,43,.3);" onclick="return confirm('Clear entire cart?')"><i class="fa fa-trash-alt"></i> Clear Cart</a>
        </div>
      </div>

      <!-- Summary -->
      <div class="cart-summary">
        <h3><i class="fa fa-receipt" style="color:var(--accent);"></i> Order Summary</h3>
        <div class="summary-row"><span>Subtotal (<?= count($rows) ?> item<?= count($rows)!=1?'s':'' ?>)</span><span>&#8369;<?= number_format($subtotal,2) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span style="color:#27ae60;">Free</span></div>
        <div class="summary-total"><span>Total</span><span>&#8369;<?= number_format($subtotal,2) ?></span></div>
        <a href="/JCMOTODrive/checkout.php" class="btn btn-gold w-100 mt-3" style="justify-content:center;padding:.9rem;font-size:1rem;">
          <i class="fa fa-credit-card"></i> Proceed to Checkout
        </a>
        <div style="margin-top:1rem;text-align:center;font-size:.8rem;color:var(--muted);">
          <i class="fa fa-lock"></i> Secure &amp; Encrypted Checkout
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
