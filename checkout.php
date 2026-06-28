<?php
$page_title = 'Checkout';
require_once 'includes/header.php';
if (!$logged_in) { header('Location: /JCMOTODrive/login.php'); exit; }
$uid = (int)$_SESSION['user_id'];

$cart = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_id FROM carts WHERE user_id=$uid"));
if (!$cart) { header('Location: /JCMOTODrive/cart.php'); exit; }
$cart_id = (int)$cart['cart_id'];
$items = mysqli_query($conn,"SELECT ci.*,p.product_name,p.price,p.image_path,p.vehicle_type,p.stock_qty,b.brand_name FROM cart_items ci JOIN products p ON ci.product_id=p.product_id JOIN brands b ON p.brand_id=b.brand_id WHERE ci.cart_id=$cart_id");
$rows=[]; $subtotal=0;
while($r=mysqli_fetch_assoc($items)){$rows[]=$r;$subtotal+=$r['price']*$r['quantity'];}
if(empty($rows)){header('Location: /JCMOTODrive/cart.php');exit;}

$modes = mysqli_query($conn,"SELECT * FROM payment_modes WHERE is_active=1");
$user_info = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE user_id=$uid"));
$error='';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $mode_id  = (int)($_POST['mode_id']??0);
    $ship_addr= trim(mysqli_real_escape_string($conn,$_POST['shipping_addr']??''));
    $notes    = trim(mysqli_real_escape_string($conn,$_POST['notes']??''));
    if(!$mode_id){$error='Please select a payment method.';}
    elseif(!$ship_addr){$error='Please enter your delivery address.';}
    else {
        mysqli_begin_transaction($conn);
        try {
            // Create order
            $total = $subtotal;
            mysqli_query($conn,"INSERT INTO orders(user_id,status_id,mode_id,total_amount,shipping_addr,notes) VALUES($uid,1,$mode_id,$total,'$ship_addr','$notes')");
            $order_id = mysqli_insert_id($conn);
            // Insert order items & reduce stock
            foreach($rows as $it){
                $price = $it['price'];
                $qty   = $it['quantity'];
                $pid   = $it['product_id'];
                mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES($order_id,$pid,$qty,$price)");
                mysqli_query($conn,"UPDATE products SET stock_qty=stock_qty-$qty WHERE product_id=$pid");
            }
            // Clear cart
            mysqli_query($conn,"DELETE FROM cart_items WHERE cart_id=$cart_id");
            mysqli_commit($conn);
            header("Location: /JCMOTODrive/orders.php?success=$order_id"); exit;
        } catch(Exception $e){
            mysqli_rollback($conn);
            $error='Order failed. Please try again.';
        }
    }
}
?>
<div class="page-header">
  <div class="container">
    <h1><i class="fa fa-credit-card" style="color:var(--primary);"></i> Checkout</h1>
    <div class="breadcrumb"><a href="/JCMOTODrive/index.php">Home</a><span>/</span><a href="/JCMOTODrive/cart.php">Cart</a><span>/</span><span>Checkout</span></div>
  </div>
</div>
<section class="section" style="padding-top:2rem;">
  <div class="container">
    <?php if($error): ?><div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
    <div style="display:grid;grid-template-columns:1fr 360px;gap:2rem;align-items:start;">
      <!-- Left: Form -->
      <div>
        <!-- Delivery Info -->
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:1.8rem;margin-bottom:1.5rem;">
          <h3 style="color:#fff;margin-bottom:1.2rem;"><i class="fa fa-map-marker-alt" style="color:var(--accent);"></i> Delivery Information</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Full Name</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user_info['first_name'].' '.$user_info['last_name']) ?>" readonly style="opacity:.7;">
            </div>
            <div class="form-group">
              <label>Phone</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($user_info['phone']??'') ?>" readonly style="opacity:.7;">
            </div>
          </div>
          <div class="form-group">
            <label>Delivery Address <span style="color:var(--primary);">*</span></label>
            <textarea name="shipping_addr" class="form-control" rows="3" placeholder="Full delivery address..." required><?= htmlspecialchars($user_info['address']??'') ?></textarea>
          </div>
          <div class="form-group">
            <label>Order Notes (optional)</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."></textarea>
          </div>
        </div>
        <!-- Payment Mode -->
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:1.8rem;">
          <h3 style="color:#fff;margin-bottom:1.2rem;"><i class="fa fa-wallet" style="color:var(--accent);"></i> Payment Method</h3>
          <div style="display:flex;flex-direction:column;gap:.7rem;">
            <?php mysqli_data_seek($modes,0); while($m=mysqli_fetch_assoc($modes)): ?>
            <label style="display:flex;align-items:center;gap:.8rem;background:var(--dark2);border:1.5px solid var(--border);border-radius:8px;padding:.9rem 1.1rem;cursor:pointer;transition:border-color .2s;" onclick="this.style.borderColor='var(--primary)'">
              <input type="radio" name="mode_id" value="<?= $m['mode_id'] ?>" required style="accent-color:var(--primary);">
              <i class="fa <?= match($m['mode_name']){
                'Cash on Delivery'=>'fa-money-bill-wave',
                'GCash'=>'fa-mobile-alt',
                'Credit Card','Debit Card'=>'fa-credit-card',
                default=>'fa-university'
              } ?>" style="color:var(--accent);width:20px;"></i>
              <span style="color:#fff;"><?= htmlspecialchars($m['mode_name']) ?></span>
            </label>
            <?php endwhile; ?>
          </div>
        </div>
      </div>

      <!-- Right: Summary -->
      <div class="cart-summary" style="position:sticky;top:80px;">
        <h3><i class="fa fa-receipt" style="color:var(--accent);"></i> Order Summary</h3>
        <?php foreach($rows as $it): ?>
        <div style="display:flex;gap:.8rem;align-items:center;padding:.7rem 0;border-bottom:1px solid var(--border);">
          <img src="<?= product_img($it['image_path'],strtolower($it['vehicle_type']),$it['product_name']) ?>" style="width:50px;height:40px;object-fit:cover;border-radius:5px;">
          <div style="flex:1;">
            <div style="font-size:.85rem;color:#fff;"><?= htmlspecialchars($it['product_name']) ?></div>
            <div style="font-size:.78rem;color:var(--muted);">x<?= $it['quantity'] ?></div>
          </div>
          <div style="color:var(--accent);font-weight:600;font-size:.9rem;">&#8369;<?= number_format($it['price']*$it['quantity'],2) ?></div>
        </div>
        <?php endforeach; ?>
        <div class="summary-row mt-2"><span>Subtotal</span><span>&#8369;<?= number_format($subtotal,2) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span style="color:#27ae60;">Free</span></div>
        <div class="summary-total"><span>Total</span><span>&#8369;<?= number_format($subtotal,2) ?></span></div>
        <button type="submit" class="btn btn-gold w-100 mt-3" style="justify-content:center;padding:.9rem;font-size:1rem;">
          <i class="fa fa-check-circle"></i> Place Order
        </button>
        <a href="/JCMOTODrive/cart.php" class="btn btn-outline w-100 mt-2" style="justify-content:center;">
          <i class="fa fa-arrow-left"></i> Back to Cart
        </a>
      </div>
    </div>
    </form>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
