<?php
// Cookieから保存されたログイン情報を取得
$saved_email = isset($_COOKIE['saved_email']) ? $_COOKIE['saved_email'] : '';
$saved_password = isset($_COOKIE['saved_password']) ? $_COOKIE['saved_password'] : '';
$keep_login_checked = isset($saved_email) && isset($saved_password) ? 'checked' : '';
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
    
        <title>ログイン | kazuhiroblog</title>
    <!-- CSSファイルを読み込み -->
        <link rel="stylesheet" href="login.css">
    </head>
    <body>

        <header>
            <div class="logo">
            <!-- ロゴのテキスト。画像に差し替える場合は <img src="logo.png" alt="4eachblog"> のように変更してください -->
                kazu
            </div>
            <div class="header-link">
                <p>ログイン</p>
            </div>
        </header>

        <main>
        <!-- ログインフォーム -->
            <form action="login_check.php" method="post" class="login-form">
                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($saved_email); ?>">
                </div>

                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($saved_password); ?>">
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="keep-login" name="keep_login" value="on" <?php echo $keep_login_checked; ?>>
                    <label for="keep-login" class="checkbox-label">ログイン状態を保持する</label>
                </div>

                <div class="form-group submit-group">
                    <input type="submit" class="submit-button" value="ログイン">
                </div>

            </form>
        </main>

        <footer>
            <p>© 2018 InterNous.inc. All rights reserved</p>
        </footer>

    </body>
</html>