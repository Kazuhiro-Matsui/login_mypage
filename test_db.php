<?php
try {
    $pdo = new PDO("mysql:dbname=lessonphp;host=localhost", "root", "Kazuhiro63@");
    echo "接続成功";
} catch (PDOException $e) {
    echo "接続失敗: " . $e->getMessage();
}
?>