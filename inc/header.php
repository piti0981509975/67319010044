<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// เพิ่มการคำนวณ base path เพื่อให้ลิงก์ทำงานได้ทั้งเมื่ออยู่ในโฟลเดอร์ย่อย
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($basePath === '.' || $basePath === '/') $basePath = '';

// ฟังก์ชันช่วยสร้าง URL ภายในไซต์
function site_url($path = '') {
    global $basePath;
    return $basePath ? $basePath . '/' . ltrim($path, '/') : ltrim($path, '/');
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= isset($page_title) ? $page_title : 'Kaiwan Shop' ?></title>
  <!-- Google Kanit -->
  <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- Tailwind CDN (for rapid prototype) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root{--maroon:#6b0716;}
    body{font-family:'Kanit',sans-serif}
    .brand-color{background-color:var(--maroon);color:white}
    .brand-text{color:var(--maroon)}
  </style>
</head>
<body class="bg-gray-50 text-gray-800">
<header class="brand-color p-4">
  <div class="container mx-auto flex items-center justify-between">
    <a href="<?= site_url('index.php') ?>" class="text-xl font-bold">Kaiwan Shop</a>
    <nav class="space-x-4">
      <a href="<?= site_url('index.php') ?>" class="hover:underline">หน้าแรก</a>
      <?php if(!is_logged_in()): ?>
        <a href="<?= site_url('auth/login.php') ?>" class="hover:underline">เข้าสู่ระบบ</a>
        <a href="<?= site_url('auth/register.php') ?>" class="hover:underline">ลงทะเบียน</a>
      <?php else: ?>
        <span>สวัสดี, <?= esc($_SESSION['user_name']) ?></span>
        <a href="<?= site_url('cart.php') ?>" class="hover:underline">ตะกร้า</a>
        <a href="<?= site_url('auth/logout.php') ?>" class="hover:underline">ออกจากระบบ</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container mx-auto p-4"></main>