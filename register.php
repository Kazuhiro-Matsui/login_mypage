<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="register.css">>
    <title>マイページ登録</title>
</head>
<body>
    <header>
        <imag src="4eachblog_logo.jpg">
        <div class="login"><a href="login.php">ログイン</a></div>
    </header>
    <main>
        <form action="register_confirm.php" method="post" enctype="multipart/form-data">
            <div class="form_contents">
                <h2>会員登録</h2>
                <div class="name">
                    <div class="hissu">必須</div>
                    <label for="name">氏名</label><br>
                    <input type="text" class="formbox" size="40" name="name" required>
                    <div class="mail">
                        <div class="hissu">必須</div>
                        <label for="mail">メールアドレス</label><br>
                        <input type="email" class="formbox" size="40" name="mail" required>
                    </div>
                    <div class="password">
                        <div class="hissu">必須</div>
                        <label for="password">パスワード</label><br>
                        <input type="password" class="formbox" size="40" name="password" id="password" pattern="^[a-zA-Z0-9]{6,}$" required>
                    </div>
                    <div class="password">
                        <div class="hissu">必須</div>
                        <label for="password_check">パスワード確認</label><br>
                        <input type="password" class="formbox" size="40" name="confirm_password" id="confirm" oninput="ConfirmPassword(this)" required>
                    </div>
                    <div class="picture">
                        <label for="picture">プロフィール写真</label><br>
                        <input type="file" id="upload"size="40" name="picture">
                    </div>
                    <div class="comments">
                        <label for="comments">コメント</label><br>
                        <textarea cols="50" rows="5" name="comments"></textarea>
                    </div>
                    <div class="toroku">
                        <button type="submit" class="submit">登録する</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
    <script>
        function ConfirmPassword(input) {
            if (input.value !== document.getElementById('password').value) {
                input.setCustomValidity('パスワードが一致しません。');
            } else {
                input.setCustomValidity('');
            }
        };

        document.getElementById("upload").addEventListener("change", function(){
            const file = this.files[0];
            const maxSize = 10 * 1024 * 1024; // 10MB
            if (file.size > maxSize) {
                alert("ファイルサイズは10MB以下にしてください。");
                this.value = ""; // Reset the input
            }
        });
    </script>
</body>
</html>