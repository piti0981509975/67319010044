<?php
require 'inc/config.php';
require 'inc/functions.php';
require_login();
$pdo = db();
$user_id = $_SESSION['user_id'];
// fetch cart
$stmt = $pdo->prepare('SELECT c.product_id, c.quantity, p.price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?');
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
if(!$items){ header('Location:/cart.php'); exit; }
// create order
$pdo->beginTransaction();
try{
  $stmt = $pdo->prepare('INSERT INTO orders (user_id,total,created_at,status) VALUES (?,?,NOW(),?)');
  $total = 0;
  foreach($items as $it) $total += $it['price']*$it['quantity'];
  $stmt->execute([$user_id,$total,'pending']);
  $order_id = $pdo->lastInsertId();
  $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
  foreach($items as $it){
    $stmtItem->execute([$order_id,$it['product_id'],$it['quantity'],$it['price']]);
  }
  // clear cart
  $pdo->prepare('DELETE FROM cart WHERE user_id=?')->execute([$user_id]);
  $pdo->commit();
  header('Location: /order_success.php?id=' . $order_id);
  exit;
}catch(Exception $e){
  $pdo->rollBack();
  echo 'Error: ' . esc($e->getMessage());
}
?>