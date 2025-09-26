<?php
session_start();
if (!isset($_POST['product_name'])) {
    header('Location: home.php');
    exit;
}
$name = $_POST['product_name'];
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (isset($_SESSION['cart'][$name])) {
    $_SESSION['cart'][$name]++;
} else {
    $_SESSION['cart'][$name] = 1;
}
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;