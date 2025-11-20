<?php
require 'inc/config.php';
require 'inc/functions.php';
$id = intval($_GET['id'] ?? 0);
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM products WHERE id=?');
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$p) { echo json_encode(['error'=>'Not found']); exit; }
echo json_encode([
  'id'=>$p['id'],
  'name'=>$p['name'],
  'description'=>$p['description'],
  'price'=>$p['price'],
  'image'=>$p['image'] ?: '/assets/no-image.png'
]);