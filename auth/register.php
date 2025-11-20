<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; $email = $_POST['email']; $pass = $_POST['password'];
    $role = 'user';
    $pdo = db();
    $h = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role,created_at) VALUES (?,?,?,?,NOW())');
    $stmt->execute([$name,$email,$h,$role]);
    header('Location: /auth/login.php');
    exit;
}
$page_title='ลงทะเบียน';
require __DIR__ . '/../inc/header.php';
?>
<form method="post" class="max-w-md bg-white p-4 rounded shadow">
  <label>ชื่อ</label><input name="name" required class="w-full border p-2 mb-2" />
  <label>อีเมล</label><input name="email" type="email" required class="w-full border p-2 mb-2" />
  <label>รหัสผ่าน</label><input name="password" type="password" required class="w-full border p-2 mb-2" />
  <button class="brand-color px-4 py-2 rounded">ลงทะเบียน</button>
</form>
<?php require __DIR__ . '/../inc/footer.php'; ?>