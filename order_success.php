<?php
require 'inc/header.php';
$id = intval($_GET['id'] ?? 0);
?>
<h1 class="text-2xl font-semibold">สั่งซื้อสำเร็จ</h1>
<p>หมายเลขคำสั่งซื้อ: <?= $id ?></p>
<p><a href="/index.php" class="text-blue-600">กลับสู่หน้าแรก</a></p>
<?php require 'inc/footer.php'; ?>