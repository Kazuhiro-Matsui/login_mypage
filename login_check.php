<?php
session_start();
mb_internal_encoding("utf8");

// データベース接続
try {
    $pdo = new PDO("mysql:dbname=lessonphp;host=localhost;", "root", "Kazuhiro63@");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<p>申し訳ございません。現在サーバーが混み合っており一時的にアクセスが出来ません。</p><p>時間をおいてから再度アクセスしてください。</p><a href=\"login.php\">ログイン画面へ戻る</a>");
}

// ログイン認証
$stmt = $pdo->prepare("SELECT * FROM login_mypage WHERE mail = :mail AND password = :password");
$stmt->bindValue(":mail", $_POST["email"]);
$stmt->bindValue(":password", $_POST["password"]);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);
$pdo = null; // データベース接続を切断

// 認証が成功した場合
if ($user) {
    // セッションにユーザー情報を保存
    $_SESSION['user'] = $user; // ★ユーザー情報をまとめてセッションに保存

    // 「ログイン状態を保持する」にチェックがある場合
    if (isset($_POST["keep_login"]) && $_POST["keep_login"] == "on") {
        setcookie("saved_email", $_POST["email"], time() + (30 * 24 * 60 * 60));
        setcookie("saved_password", $_POST["password"], time() + (30 * 24 * 60 * 60));
    } else {
        // チェックがない場合はCookieを削除
        setcookie("saved_email", "", time() - 3600);
        setcookie("saved_password", "", time() - 3600);
    }

    // マイページへリダイレクト
    header("Location: mypage.php");
    exit();

} else {
    // 認証が失敗した場合
    // ログインページにリダイレクトし、エラーメッセージを渡すなどの処理も可能
    die("<p>メールアドレスかパスワードが間違っています。</p><p>時間をおいてから再度アクセスしてください。</p><a href=\"login.php\">ログイン画面へ戻る</a>");
}
?>