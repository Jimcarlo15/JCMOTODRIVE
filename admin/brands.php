<?php
$page_title = 'Manage Brands';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand_id = (int)($_POST['brand_id'] ?? 0);
    $name     = trim(mysqli_real_escape_string($conn, $_POST['brand_name'] ?? ''));
    $type     = mysqli_real_escape_string($conn, $_POST['vehicle_type'] ?? 'Both');
    $desc     = trim(mysqli_real_escape_string($conn, $_POST['description'] ?? ''));
    
    // Slug generation
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    if (!$slug) $slug = 'brand-' . time();

    // Image Upload Handler
    $logo_path = $_POST['current_logo'] ?? '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $new_name = 'brand_' . time() . '.' . $ext;
            $dest_path = '../assets/images/' . $new_name;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], dirname(__DIR__) . '/assets/images/' . $new_name)) {
                $logo_path = 'assets/images/' . $new_name;
            }
        }
    }

    if ($action === 'add') {
        mysqli_query($conn, "INSERT INTO brands(brand_name, brand_slug, logo_path, description, vehicle_type) VALUES('$name', '$slug', '$logo_path', '$desc', '$type')");
        header('Location: /JCMOTODrive/admin/brands.php?msg=added'); exit;
    } elseif ($action === 'edit' && $brand_id) {
        mysqli_query($conn, "UPDATE brands SET brand_name='$name', brand_slug='$slug', logo_path='$logo_path', description='$desc', vehicle_type='$type' WHERE brand_id=$brand_id");
        header('Location: /JCMOTODrive/admin/brands.php?msg=updated'); exit;
    }
}

if ($action === 'delete') {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "UPDATE brands SET is_active=0 WHERE brand_id=$id");
    header('Location: /JCMOTODrive/admin/brands.php?msg=deleted'); exit;
}

if (isset($_GET['msg'])) {
    $m = $_GET['msg'];
    if ($m === 'added') $msg = '<div class="alert alert-success">Brand added successfully.</div>';
    if ($m === 'updated') $msg = '<div class="alert alert-success">Brand updated successfully.</div>';
    if ($m === 'deleted') $msg = '<div class="alert alert-info">Brand deleted.</div>';
}

$brands = mysqli_query($conn, "SELECT * FROM brands WHERE is_active=1 ORDER BY brand_name");
?>

<div class="page-title d-flex justify-between align-center">
  <div>
    <h1><?= $action === 'list' ? 'Manage Brands' : ($action === 'add' ? 'Add New Brand' : 'Edit Brand') ?></h1>
  </div>
  <?php if ($action === 'list'): ?>
  <a href="?action=add" class="btn btn-primary"><i class="fa fa-plus"></i> Add Brand</a>
  <?php else: ?>
  <a href="/JCMOTODrive/admin/brands.php" class="btn btn-outline"><i class="fa fa-arrow-left"></i> Back</a>
  <?php endif; ?>
</div>

<?= $msg ?>

<?php if ($action === 'list'): ?>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr>
        <th width="80">Logo</th>
        <th>Brand Name</th>
        <th>Type</th>
        <th width="150" class="text-center">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($brands)===0): ?>
      <tr><td colspan="4" class="text-center py-3">No brands found.</td></tr>
      <?php else: ?>
      <?php while($b = mysqli_fetch_assoc($brands)): ?>
      <tr>
        <td>
          <img src="<?= admin_img($b['logo_path'], $b['brand_name']) ?>" alt="Logo">
        </td>
        <td><strong style="color:#fff;"><?= htmlspecialchars($b['brand_name']) ?></strong></td>
        <td><span class="badge badge-secondary"><?= $b['vehicle_type'] ?></span></td>
        <td class="text-center">
          <a href="?action=edit&id=<?= $b['brand_id'] ?>" class="btn btn-sm" style="background:rgba(52,152,219,.15);color:#3498db;border:1px solid rgba(52,152,219,.3);" title="Edit"><i class="fa fa-edit"></i></a>
          <a href="?action=delete&id=<?= $b['brand_id'] ?>" class="btn btn-sm btn-danger" data-confirm="Are you sure you want to delete this brand?" title="Delete"><i class="fa fa-trash"></i></a>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php if ($action === 'add' || $action === 'edit'): 
    $edit_brand = null;
    if ($action === 'edit' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $edit_brand = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM brands WHERE brand_id=$id"));
        if (!$edit_brand) { header('Location: /JCMOTODrive/admin/brands.php'); exit; }
    }
?>
<div class="form-card" style="max-width:700px;">
  <form method="POST" enctype="multipart/form-data">
    <?php if($edit_brand): ?><input type="hidden" name="brand_id" value="<?= $edit_brand['brand_id'] ?>"><?php endif; ?>
    <div class="form-group">
      <label>Brand Name <span class="text-accent">*</span></label>
      <input type="text" name="brand_name" class="form-control" required value="<?= htmlspecialchars($edit_brand['brand_name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Vehicle Type</label>
      <select name="vehicle_type" class="form-control">
        <option value="Both" <?= ($edit_brand['vehicle_type']??'') === 'Both' ? 'selected' : '' ?>>Both (Car & Motorcycle)</option>
        <option value="Car" <?= ($edit_brand['vehicle_type']??'') === 'Car' ? 'selected' : '' ?>>Car Only</option>
        <option value="Motorcycle" <?= ($edit_brand['vehicle_type']??'') === 'Motorcycle' ? 'selected' : '' ?>>Motorcycle Only</option>
      </select>
    </div>
    <div class="form-group">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($edit_brand['description'] ?? '') ?></textarea>
    </div>
    <div class="form-group">
      <label>Brand Logo Image (Optional)</label>
      <?php if($edit_brand && $edit_brand['logo_path']): ?>
        <div class="mb-1"><img src="/JCMOTODrive/<?= $edit_brand['logo_path'] ?>" style="height:60px; border-radius:4px;"></div>
        <input type="hidden" name="current_logo" value="<?= htmlspecialchars($edit_brand['logo_path']) ?>">
      <?php endif; ?>
      <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <div class="mt-3">
      <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $action === 'add' ? 'Save Brand' : 'Update Brand' ?></button>
    </div>
  </form>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
