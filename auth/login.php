<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email']; $pass = $_POST['password'];
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $stmt->execute([$email]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if($u && password_verify($pass, $u['password'])){
        session_start();
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['user_name'] = $u['name'];
        $_SESSION['user_role'] = $u['role'];
        header('Location: /index.php'); exit;
    } else {
        $error = 'ข้อมูลไม่ถูกต้อง';
    }
}
$page_title='เข้าสู่ระบบ';
require __DIR__ . '/../inc/header.php';
?>
<?php if(!empty($error)): ?><div class="bg-red-100 p-2 mb-2 text-red-800"><?= esc($error) ?></div><?php endif; ?>
<form method="post" class="max-w-md bg-white p-4 rounded shadow">
  <label>อีเมล</label><input name="email" type="email" required class="w-full border p-2 mb-2" />
  <label>รหัสผ่าน</label><input name="password" type="password" required class="w-full border p-2 mb-2" />
  <button class="brand-color px-4 py-2 rounded">เข้าสู่ระบบ</button>
</form>
<?php require __DIR__ . '/../inc/footer.php'; ?>