<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/functions.php';
require_login();
if($_SESSION['user_role'] !== 'seller'){ echo 'ต้องเป็น seller'; exit;}
$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM products WHERE seller_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1 class="text-2xl font-semibold">Seller Dashboard</h1>
<a href="/seller/product_add.php" class="brand-color px-3 py-2 rounded inline-block mt-2">เพิ่มสินค้า</a>
<div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
<?php foreach($products as $p): ?>
  <div class="bg-white p-3 rounded shadow">
    <img src="<?= esc($p['image']) ?>" class="h-36 w-full object-contain mb-2" />
    <h3 class="font-semibold"><?= esc($p['name']) ?></h3>
    <p class="text-sm">ราคา <?= number_format($p['price'],2) ?> ฿</p>
    <p class="text-sm">สถานะ: <?= $p['approved'] ? 'อนุมัติ' : 'รออนุมัติ' ?></p>
  </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>