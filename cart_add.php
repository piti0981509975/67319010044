<?php
require 'inc/config.php';
require 'inc/functions.php';
header('Content-Type: application/json');
session_start();
$product_id = intval($_POST['product_id'] ?? 0);
$qty = max(1,intval($_POST['quantity'] ?? 1));
$pdo = db();
if(is_logged_in()){
    // add to DB cart
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT id FROM cart WHERE user_id=? AND product_id=?');
    $stmt->execute([$user_id,$product_id]);
    $exists = $stmt->fetchColumn();
    if($exists){
        $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE id=?')->execute([$qty,$exists]);
    } else {
        $pdo->prepare('INSERT INTO cart (user_id,product_id,quantity,created_at) VALUES (?,?,?,NOW())')->execute([$user_id,$product_id,$qty]);
    }
    echo json_encode(['success'=>true,'message'=>'เพิ่มลงตะกร้าแล้ว']);
} else {
    // fallback to session cart
    if(!isset($_SESSION['guest_cart'])) $_SESSION['guest_cart'] = [];
    if(isset($_SESSION['guest_cart'][$product_id])) $_SESSION['guest_cart'][$product_id] += $qty;
    else $_SESSION['guest_cart'][$product_id] = $qty;
    echo json_encode(['success'=>true,'message'=>'เพิ่มลงตะกร้า (guest)']);
}
?>