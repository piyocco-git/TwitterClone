<?php
///////////////////////////////////////
// ライクコントローラー
///////////////////////////////////////

//　設定読み込み
include_once '../config.php';
//　関数読み込み
include_once '../util.php';

// いいね！操作モデルを読み込む
include_once '../Models/likes.php';

// ログインチェック
$user = getUserSession();

if (!$user) {
    // 404エラー
    exit;
}


if(isset($_POST['tweet_id'])) {
    $data = [
        'tweet_id' => $_POST['tweet_id'],
        'user_id' => $user['id'],
    ];
    // いいね！登録
    $like_id = createLike($data);
}


if (isset($_POST['like_id'])) {
    // いいね！削除
    $data = [
        'like_id' => $_POST['like_id'],
        'user_id' => $user['id'],
    ];
    deleteLike($data);
}

$response = [
    'message' => 'successful',
    // いいね！したときに値が入る
    'like_id' => $like_id,
];
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);