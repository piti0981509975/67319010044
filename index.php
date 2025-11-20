<?php
$page_title = 'หน้าแรก - Kaiwan Shop';
require 'inc/header.php';
$pdo = db();
$stmt = $pdo->prepare('SELECT p.*, s.name as seller_name FROM products p LEFT JOIN sellers s ON p.seller_id=s.id WHERE p.approved=1 ORDER BY p.id DESC');
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1 class="text-2xl font-semibold mb-4 brand-text">สินค้าทั้งหมด</h1>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
<?php foreach($products as $p): ?>
  <div class="bg-white p-4 rounded shadow">
    <img src="<?= esc($p['image']) ?>" class="h-44 w-full object-contain mb-2" />
    <h3 class="font-semibold"><?= esc($p['name']) ?></h3>
    <p class="text-sm text-gray-600"><?= esc($p['seller_name'] ?? 'ร้านทั่วไป') ?></p>
    <p class="mt-2 font-bold"><?= number_format($p['price'],2) ?> ฿</p>
    <div class="mt-3 flex gap-2">
      <button onclick="quickView(<?= $p['id'] ?>)" class="px-3 py-1 border rounded">ดูเร็ว</button>
      <form method="post" action="/cart_add.php" class="inline">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <input type="hidden" name="quantity" value="1">
        <button class="px-3 py-1 brand-color rounded text-sm">ใส่ตะกร้า</button>
      </form>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php require 'inc/footer.php'; ?>