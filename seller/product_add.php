<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';
require_login();
if($_SESSION['user_role'] !== 'seller'){ echo 'ต้องเป็น seller'; exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; $desc = $_POST['description']; $price = floatval($_POST['price']);
    $image = $_POST['image'] ?: '/assets/no-image.png';
    $pdo = db();
    $stmt = $pdo->prepare('INSERT INTO products (seller_id,name,description,price,image,approved,created_at) VALUES (?,?,?,?,?,0,NOW())');
    $stmt->execute([$_SESSION['user_id'],$name,$desc,$price,$image]);
    header('Location: /seller/index.php');
    exit;
}
require __DIR__ . '/../inc/header.php';
?>
<h1 class="text-2xl font-semibold">เพิ่มสินค้า</h1>
<form method="post" class="bg-white p-4 rounded shadow max-w-lg">
  <label>ชื่อ</label><input name="name" class="w-full border p-2 mb-2" required>
  <label>คำอธิบาย</label><textarea name="description" class="w-full border p-2 mb-2"></textarea>
  <label>ราคา</label><input name="price" class="w-full border p-2 mb-2" required>
  <label>URL รูปภาพ</label><input name="image" class="w-full border p-2 mb-2" placeholder="/assets/xxx.jpg">
  <button class="brand-color px-4 py-2 rounded">บันทึก (รออนุมัติ)</button>
</form>
<?php require __DIR__ . '/../inc/footer.php'; ?>