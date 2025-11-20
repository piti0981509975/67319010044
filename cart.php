<?php
$page_title='ตะกร้าของฉัน';
require 'inc/header.php';
$pdo = db();
$items = [];
$total = 0;
if(is_logged_in()){
    $stmt = $pdo->prepare('SELECT c.*, p.name, p.price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?');
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $gc = $_SESSION['guest_cart'] ?? [];
    if($gc){
        $ids = implode(',', array_keys($gc));
        $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
        $prods = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach($prods as $p) {
            $items[] = ['product_id'=>$p['id'],'quantity'=>$gc[$p['id']],'name'=>$p['name'],'price'=>$p['price']];
        }
    }
}
?>
<h1 class="text-2xl font-semibold mb-4">ตะกร้าของฉัน</h1>
<?php if(empty($items)): ?>
  <p>ตะกร้าว่าง - <a href="/index.php" class="text-blue-600">กลับไปเลือกสินค้า</a></p>
<?php else: ?>
  <div class="bg-white p-4 rounded shadow">
    <table class="w-full">
      <thead><tr><th>สินค้า</th><th>ราคา</th><th>จำนวน</th><th>รวม</th></tr></thead>
      <tbody>
      <?php foreach($items as $it): $subtotal = $it['price']*$it['quantity']; $total += $subtotal; ?>
        <tr>
          <td><?= esc($it['name']) ?></td>
          <td><?= number_format($it['price'],2) ?></td>
          <td><?= $it['quantity'] ?></td>
          <td><?= number_format($subtotal,2) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="mt-4 text-right">
      <p class="font-bold">ราคารวม: <?= number_format($total,2) ?> ฿</p>
      <a href="/checkout.php" class="inline-block mt-2 px-4 py-2 brand-color rounded">ชำระเงิน</a>
    </div>
  </div>
<?php endif; ?>
<?php require 'inc/footer.php'; ?>