<?php
// 設定関連
include_once('../config.php');
// 関数
include_once('../util.php');

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <?php include_once('../Views/common/head.php'); ?>
    <meta name="description" content="つぶやく画面です">
    <title>つぶやく画面 / Twitterクローン</title>
</head>

<body class="home">
    <div class="container">
        <?php include_once('../Views/common/side.php'); ?>
        <div class="main">
            <div class="main-header">
                <h1>つぶやく</h1>
            </div>

            <!-- つぶやく投稿エリア -->
            <div class="tweet-post">
                <div class="my-icon"><img src="<?php echo HOME_URL; ?>Views/img_uploaded/user/sample-person.jpg" alt="ユーザーのアイコン画像"></div>
                <div class="input-area">
                    <form action="post.php" method="post" enctype="multipart/form-data"></form>
                    <textarea name="body" placeholder="いまどうしてる？？" maxlength="140"></textarea>
                    <div class="bottom-area">
                        <div class="mb-0">
                            <input type="file" name="image"class="form-control form-control-sm">
                        </div>
                        <button class="btn" type="submit">つぶやく</button>
                    </div>
                </div>
            </div>

            <!-- 仕切りエリア -->
            <div class="ditch"></div>

            
        </div>
    </div>
    <?php include_once('../Views/common/foot.php'); ?>
</body>
</html>