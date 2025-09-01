<?php
session_start();

// セッションを破棄
session_destroy();

// ログイン状態保持のCookieも削除（オプション）
// setcookie("saved_email", "", time() - 3600);
// setcookie("saved_password", "", time() - 3600);

// ログイン画面にリダイレクト
header("Location: login.php");
exit;
?>