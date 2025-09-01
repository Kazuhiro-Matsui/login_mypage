<?php
mb_internal_encoding("utf8");
session_start();
if (empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="mypage.css">
    <title>マイページ</title>
</head>
<body>
    <header>
        <div class="logo">
            kazu
        </div>
        <div class="header-link">
            <a href="#">ログアウト</a>
        </div>
    </header>
    <main>
        <div class="profile-container">
            <h2>会員情報</h2>
            
            <div class="welcome-message">

                こんにちは！ <?php echo $_SESSION["user"]["name"]; ?>さん
            </div>

            <div class="profile-content">
                <div class="profile-picture">
                    <!-- プロフィール画像のパスを適切に設定してください -->
                    <img src="./img/<?php echo $_SESSION["user"]["picture"]; ?>" alt="プロフィール写真">
                </div>
                <div class="profile-details">
                    <p><strong>氏名：</strong><?php echo $_SESSION["user"]["name"]; ?></p>
                    <p><strong>メール：</strong><?php echo $_SESSION["user"]["mail"]; ?></p>
                    <p><strong>パスワード：</strong><?php echo $_SESSION["user"]["password"]; ?></p>
                </div>
            </div>

            <div class="profile-comment">
                <?php echo $_SESSION["user"]["comments"]; ?>
            </div>


            <div class="edit-button-container">
                <!-- 編集ページへのリンクを想定 -->
                <a href="mypage_hensyu.php" class="edit-button">編集する</a>
                <a href="log_out.php" class="logout-button">ログアウト</a>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2018 InterNous.inc. All rights reserved</p>
    </footer>

</body>
</html>
<?php
// セッションにユーザー情報を保存

?>
