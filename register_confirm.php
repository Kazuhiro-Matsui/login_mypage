<?php
mb_internal_encoding("utf8");


$temp_picture_name = $_FILES["picture"]["tmp_name"];
$original_picture_name = $_FILES["picture"]["name"];
$upload_dir = "./img/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
    
$path_filename = $upload_dir . $original_picture_name;
move_uploaded_file($temp_picture_name, $path_filename);

    // imgディレクトリが存在しない場合は作成

    

?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>マイページ登録</title>
        <link rel="stylesheet" href="register_confirm.css">
    </head>
    <body>
        <h1>会員登録確認</h1>
        <p>こちらの内容で登録しても宜しいでしょうか？</p>
        <div class="confirm_contents">
            <p>氏名: <?php echo $_POST["name"]; ?></p>
            <p>メールアドレス: <?php echo $_POST["mail"]; ?></p>
            <p>パスワード: <?php echo $_POST["password"]; ?></p>
            <p>プロフィール写真: <img src="<?php echo $path_filename; ?>" alt="プロフィール写真"></p>
            <p>コメント: <?php echo nl2br($_POST["comments"]); ?></p>
        </div>
        <div class="button_area">
            <form action="register.php">
                
                <button type="submit">戻る</button>
            </form>
            <form action="register_insert.php" method="post">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($_POST["name"]); ?>">
                <input type="hidden" name="mail" value="<?php echo htmlspecialchars($_POST["mail"]); ?>">
                <input type="hidden" name="password" value="<?php echo htmlspecialchars($_POST["password"]); ?>">
                <input type="hidden" name="comments" value="<?php echo htmlspecialchars($_POST["comments"]); ?>">
                <input type="hidden" name="picture" value="<?php echo htmlspecialchars($original_picture_name); ?>">
                <button type="submit">登録する</button>
            </form>
        </div>
