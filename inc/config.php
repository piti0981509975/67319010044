<?php
// inc/config.php - edit DB credentials for your XAMPP MySQL (usually root with no password)
define('DB_HOST','127.0.0.1');
define('DB_NAME','kaiwan_shop_db');
define('DB_USER','root');
define('DB_PASS',''); // set if you have a password

function db(){
    static $pdo = null;
    if($pdo === null){
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    return $pdo;
}
?>