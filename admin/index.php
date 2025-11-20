<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/functions.php';
require_login();
if($_SESSION['user_role'] !== 'admin'){ echo 'ต้องเป็น admin'; exit;}
$pdo = db();
$users = $pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$products = $pdo->query('SELECT p.*, s.name as seller_name FROM products p LEFT JOIN sellers s ON p.seller_id=s.id ORDER BY p.id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<h1 class="text-2xl font-semibold">Admin Dashboard</h1>
<h2 class="mt-4 font-semibold">ผู้ใช้</h2>
<table class="w-full bg-white rounded shadow mt-2"><thead><tr><th>id</th><th>name</th><th>email</th><th>role</th></tr></thead><tbody>
<?php foreach($users as $u): ?>
<tr><td><?= $u['id'] ?></td><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= $u['role'] ?></td></tr>
<?php endforeach; ?>
</tbody></table>
<h2 class="mt-4 font-semibold">สินค้า (จัดการการอนุมัติ)</h2>
<table class="w-full bg-white rounded shadow mt-2"><thead><tr><th>ID</th><th>ชื่อ</th><th>ผู้ขาย</th><th>สถานะ</th><th>การกระทำ</th></tr></thead><tbody>
<?php foreach($products as $p): ?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><?= esc($p['name']) ?></td>
  <td><?= esc($p['seller_name']) ?></td>
  <td><?= $p['approved'] ? 'อนุมัติ' : 'รออนุมัติ' ?></td>
  <td>
    <?php if(!$p['approved']): ?>
      <form method="post" action="/admin/approve_product.php" style="display:inline">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button class="px-2 py-1 brand-color rounded">อนุมัติ</button>
      </form>
    <?php endif; ?>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>