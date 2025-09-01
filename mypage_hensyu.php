<?php
mb_internal_encoding("utf8");
session_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="mypage_hensyu.css">
    <title>マイページ登録</title>
</head>
<body>
    <main>
        <div class="profile-container">
            <h2>会員情報</h2>
            
            <div>
                <p class="welcome-message">こんにちは！ <?php echo $_SESSION["user"]["name"]; ?>さん</p>
            </div>
            
            <div class="profile-content">
                <div class="profile-picture">
                    <!-- プロフィール画像のパスを適切に設定してください -->
                    <img src="./img/<?php echo $_SESSION["user"]["picture"]; ?>" alt="プロフィール写真">
                </div>
                <form method="post" action="mypage_update.php">
                    <div class="profile-details">
                        <p><strong>氏名：</strong><input type="text" name="name" value="<?php echo $_SESSION["user"]["name"]; ?>"></p>
                        <p><strong>メール：</strong><input type="email" name="mail" value="<?php echo $_SESSION["user"]["mail"]; ?>"></p>
                        <p><strong>パスワード：</strong><input type="password" name="password" value="<?php echo $_SESSION["user"]["password"]; ?>"></p>
                    </div>
            

                    <div class="profile-comment">
                        <textarea name="comments" rows="4" cols="50"><?php echo $_SESSION["user"]["comments"]; ?></textarea>
                    </div>
                    <button type="submit" class="update-button">この内容に変更する</button>
                </form>
                <div>
                    <a href="log_out.php" class="logout-button">ログアウト</a>
                </div>


            </div>
        
        </div>
    </main>

    <footer>
        <p>© 2018 InterNous.inc. All rights reserved</p>
    </footer>