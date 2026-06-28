<?php
session_start();
require_once 'includes/mysqli_connect.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='customer') { header('Location: /JCMOTODrive/login.php'); exit; }
$uid = (int)$_SESSION['user_id'];

// Get or create cart
$cart = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_id FROM carts WHERE user_id=$uid"));
if (!$cart) { mysqli_query($conn,"INSERT INTO carts(user_id) VALUES($uid)"); $cart=mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_id FROM carts WHERE user_id=$uid")); }
$cart_id = (int)$cart['cart_id'];

$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$ref    = $_GET['ref']    ?? ($_POST['ref'] ?? 'products');

switch($action) {
    case 'add':
        $pid = (int)($_GET['pid'] ?? $_POST['pid'] ?? 0);
        $qty = max(1,(int)($_POST['qty'] ?? 1));
        if ($pid) {
            $stock = (int)(mysqli_fetch_assoc(mysqli_query($conn,"SELECT stock_qty FROM products WHERE product_id=$pid AND is_active=1"))['stock_qty'] ?? 0);
            if ($stock > 0) {
                $exists = mysqli_fetch_assoc(mysqli_query($conn,"SELECT cart_item_id,quantity FROM cart_items WHERE cart_id=$cart_id AND product_id=$pid"));
                if ($exists) {
                    $new_qty = min($stock, $exists['quantity'] + $qty);
                    mysqli_query($conn,"UPDATE cart_items SET quantity=$new_qty WHERE cart_item_id={$exists['cart_item_id']}");
                } else {
                    mysqli_query($conn,"INSERT INTO cart_items(cart_id,product_id,quantity) VALUES($cart_id,$pid,$qty)");
                }
            }
        }
        // Redirect back
        $dest = match($ref) {
            'index'   => '/JCMOTODrive/index.php',
            'brand'   => '/JCMOTODrive/brand.php?id='.((int)($_GET['bid']??0)),
            'product' => '/JCMOTODrive/product.php?id='.$pid,
            default   => '/JCMOTODrive/products.php'
        };
        header("Location: /JCMOTODrive/cart.php?msg=added");
        exit;

    case 'update':
        $cid = (int)($_POST['cart_item_id'] ?? 0);
        $qty = max(1,(int)($_POST['qty'] ?? 1));
        if ($cid) mysqli_query($conn,"UPDATE cart_items SET quantity=$qty WHERE cart_item_id=$cid AND cart_id=$cart_id");
        header('Location: /JCMOTODrive/cart.php'); exit;

    case 'remove':
        $cid = (int)($_GET['cid'] ?? 0);
        if ($cid) mysqli_query($conn,"DELETE FROM cart_items WHERE cart_item_id=$cid AND cart_id=$cart_id");
        header('Location: /JCMOTODrive/cart.php?msg=removed'); exit;

    case 'clear':
        mysqli_query($conn,"DELETE FROM cart_items WHERE cart_id=$cart_id");
        header('Location: /JCMOTODrive/cart.php'); exit;

    default:
        header('Location: /JCMOTODrive/cart.php'); exit;
}
