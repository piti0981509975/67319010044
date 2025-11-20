<?php
require_once __DIR__ . '/../inc/config.php';
require_once __DIR__ . '/../inc/functions.php';
require_login();
if($_SESSION['user_role'] !== 'admin'){ echo 'ต้องเป็น admin'; exit;}
$id = intval($_POST['id'] ?? 0);
$pdo = db();
$pdo->prepare('UPDATE products SET approved=1 WHERE id=?')->execute([$id]);
header('Location: /admin/index.php');
exit;
?>