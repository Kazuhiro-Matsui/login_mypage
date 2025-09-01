<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
mb_internal_encoding("utf8");
session_start();
// データベース接続
try {
    $pdo = new PDO("mysql:dbname=lessonphp;host=localhost", "root", "Kazuhiro63@");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("DB Connection Error: " . $e->getMessage());
    die("<p>申し訳ございません。現在サーバーが混み合っており一時的にアクセスが出来ません。</p>
        <p>時間をおいてから再度アクセスしてください。</p>
        <a href=\"login.php\">ログイン画面へ戻る</a>");
}

// データ更新処理
$stmt = $pdo->prepare("update login_mypage set name=?, mail=?, password=?, comments=? where id=?");
$stmt->execute([$_POST["name"], $_POST["mail"], $_POST["password"], $_POST["comments"], $_SESSION["user"]["id"]]);

$stmt = $pdo->prepare("select * from login_mypage where id = ?");
$stmt->execute([$_SESSION["user"]["id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$_SESSION["user"] = $user;
$pdo = null;
header("Location: mypage.php");
exit;
?>