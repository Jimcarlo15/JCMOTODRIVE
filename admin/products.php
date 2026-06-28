<?php
$page_title = 'Manage Products';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $brand_id   = (int)$_POST['brand_id'];
    $name       = trim(mysqli_real_escape_string($conn, $_POST['product_name'] ?? ''));
    $type       = mysqli_real_escape_string($conn, $_POST['vehicle_type'] ?? 'Car');
    $price      = (float)$_POST['price'];
    $stock      = (int)$_POST['stock_qty'];
    $desc       = trim(mysqli_real_escape_string($conn, $_POST['description'] ?? ''));
    $specs      = trim(mysqli_real_escape_string($conn, $_POST['specs'] ?? ''));
    $featured   = isset($_POST['is_featured']) ? 1 : 0;
    
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    if (!$slug) $slug = 'prod-' . time();

    // Image Upload
    $image_path = $_POST['current_image'] ?? '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $new_name = 'prod_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], dirname(__DIR__) . '/assets/images/' . $new_name)) {
                $image_path = 'assets/images/' . $new_name;
            }
        }
    }

    if ($action === 'add') {
        mysqli_query($conn, "INSERT INTO products(brand_id, product_name, slug, description, specs, price, stock_qty, image_path, vehicle_type, is_featured) VALUES($brand_id, '$name', '$slug', '$desc', '$specs', $price, $stock, '$image_path', '$type', $featured)");
        header('Location: /JCMOTODrive/admin/products.php?msg=added'); exit;
    } elseif ($action === 'edit' && $product_id) {
        mysqli_query($conn, "UPDATE products SET brand_id=$brand_id, product_name='$name', slug='$slug', description='$desc', specs='$specs', price=$price, stock_qty=$stock, image_path='$image_path', vehicle_type='$type', is_featured=$featured WHERE product_id=$product_id");
        header('Location: /JCMOTODrive/admin/products.php?msg=updated'); exit;
    }
}

if ($action === 'delete') {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "UPDATE products SET is_active=0 WHERE product_id=$id");
    header('Location: /JCMOTODrive/admin/products.php?msg=deleted'); exit;
}

if (isset($_GET['msg'])) {
    $m = $_GET['msg'];
    if ($m === 'added') $msg = '<div class="alert alert-success">Product added successfully.</div>';
    if ($m === 'updated') $msg = '<div class="alert alert-success">Product updated successfully.</div>';
    if ($m === 'deleted') $msg = '<div class="alert alert-info">Product deleted.</div>';
}

$products = mysqli_query($conn, "SELECT p.*, b.brand_name FROM products p JOIN brands b ON p.brand_id=b.brand_id WHERE p.is_active=1 ORDER BY p.created_at DESC");
$brands_res = mysqli_query($conn, "SELECT brand_id, brand_name FROM brands WHERE is_active=1 ORDER BY brand_name");
$brands_list = []; while($br = mysqli_fetch_assoc($brands_res)) { $brands_list[] = $br; }
?>

<div class="page-title d-flex justify-between align-center">
  <div>
    <h1><?= $action === 'list' ? 'Manage Products' : ($action === 'add' ? 'Add New Product' : 'Edit Product') ?></h1>
  </div>
  <?php if ($action === 'list'): ?>
  <a href="?action=add" class="btn btn-primary"><i class="fa fa-plus"></i> Add Product</a>
  <?php else: ?>
  <a href="/JCMOTODrive/admin/products.php" class="btn btn-outline"><i class="fa fa-arrow-left"></i> Back</a>
  <?php endif; ?>
</div>

<?= $msg ?>

<?php if ($action === 'list'): ?>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th width="70">Image</th>
        <th>Product Name</th>
        <th>Brand</th>
        <th>Price</th>
        <th>Stock</th>
        <th width="150" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($products)===0): ?>
      <tr><td colspan="6" class="text-center py-3">No products found.</td></tr>
      <?php else: ?>
      <?php while($p = mysqli_fetch_assoc($products)): ?>
      <tr>
        <td><img src="<?= admin_img($p['image_path'], $p['product_name']) ?>" alt="Image"></td>
        <td>
          <strong style="color:#fff;"><?= htmlspecialchars($p['product_name']) ?></strong>
          <?php if($p['is_featured']): ?> <span class="badge badge-warning" style="font-size:.6rem;"><i class="fa fa-star"></i> Featured</span> <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($p['brand_name']) ?> <br><span style="font-size:.7rem;color:var(--muted);"><?= $p['vehicle_type'] ?></span></td>
        <td style="color:var(--accent);font-weight:600;">&#8369;<?= number_format($p['price'], 2) ?></td>
        <td>
          <?php if($p['stock_qty'] > 0): ?> <span class="badge badge-success"><?= $p['stock_qty'] ?> in stock</span>
          <?php else: ?> <span class="badge badge-danger">Out of stock</span> <?php endif; ?>
        </td>
        <td class="text-center">
          <a href="?action=edit&id=<?= $p['product_id'] ?>" class="btn btn-sm" style="background:rgba(52,152,219,.15);color:#3498db;border:1px solid rgba(52,152,219,.3);" title="Edit"><i class="fa fa-edit"></i></a>
          <a href="?action=delete&id=<?= $p['product_id'] ?>" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this product?" title="Delete"><i class="fa fa-trash"></i></a>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php if ($action === 'add' || $action === 'edit'): 
    $edit = null;
    if ($action === 'edit' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id"));
        if (!$edit) { header('Location: /JCMOTODrive/admin/products.php'); exit; }
    }
?>
<div class="form-card" style="max-width:800px;">
  <form method="POST" enctype="multipart/form-data">
    <?php if($edit): ?><input type="hidden" name="product_id" value="<?= $edit['product_id'] ?>"><?php endif; ?>
    
    <div class="form-row">
      <div class="form-group">
        <label>Product Name <span class="text-accent">*</span></label>
        <input type="text" name="product_name" class="form-control" required value="<?= htmlspecialchars($edit['product_name'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Brand <span class="text-accent">*</span></label>
        <select name="brand_id" class="form-control" required>
          <option value="">Select Brand</option>
          <?php foreach($brands_list as $br): ?>
          <option value="<?= $br['brand_id'] ?>" <?= ($edit['brand_id']??'')==$br['brand_id']?'selected':'' ?>><?= htmlspecialchars($br['brand_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Vehicle Type</label>
        <select name="vehicle_type" class="form-control">
          <?php foreach(['Car','Motorcycle','SUV','Truck','Other'] as $t): ?>
          <option value="<?= $t ?>" <?= ($edit['vehicle_type']??'')===$t?'selected':'' ?>><?= $t ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Price (&#8369;) <span class="text-accent">*</span></label>
        <input type="number" step="0.01" name="price" class="form-control" required value="<?= htmlspecialchars($edit['price'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Stock Quantity <span class="text-accent">*</span></label>
        <input type="number" name="stock_qty" class="form-control" required value="<?= htmlspecialchars($edit['stock_qty'] ?? 1) ?>">
      </div>
    </div>

    <div class="form-group">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($edit['description'] ?? '') ?></textarea>
    </div>
    
    <div class="form-group">
      <label>Specifications (One per line or paragraph)</label>
      <textarea name="specs" class="form-control" rows="4"><?= htmlspecialchars($edit['specs'] ?? '') ?></textarea>
    </div>

    <div class="form-row" style="align-items:flex-end;">
      <div class="form-group">
        <label>Product Image (Optional)</label>
        <?php if($edit && $edit['image_path']): ?>
          <div class="mb-1"><img src="/JCMOTODrive/<?= $edit['image_path'] ?>" style="height:60px; border-radius:4px;"></div>
          <input type="hidden" name="current_image" value="<?= htmlspecialchars($edit['image_path']) ?>">
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>
      <div class="form-group">
        <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer;">
          <input type="checkbox" name="is_featured" value="1" <?= ($edit['is_featured']??0) ? 'checked' : '' ?> style="width:18px;height:18px;accent-color:var(--primary);">
          <span>Mark as Featured Product</span>
        </label>
      </div>
    </div>

    <div class="mt-3">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $action === 'add' ? 'Save Product' : 'Update Product' ?></button>
    </div>
  </form>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
