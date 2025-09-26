<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name'])) {
    $productName = $_POST['product_name'];
    if (isset($_SESSION['cart'][$productName])) {
        unset($_SESSION['cart'][$productName]);
    }
}

// 移除後導回購物車頁
header("Location: cart.php");
exit;