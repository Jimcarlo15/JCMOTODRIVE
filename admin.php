<?php
session_start();

// If the user is already logged in as an admin, redirect them straight to the orders page
if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header('Location: /JCMOTODrive/admin/orders.php');
    exit;
} else {
    // Otherwise, redirect them to the admin login page first
    header('Location: /JCMOTODrive/admin/login.php');
    exit;
}
