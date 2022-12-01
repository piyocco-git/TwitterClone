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
// 通知操作モデルを読み込む
include_once '../Models/notifications.php';

include_once '../Models/tweets.php';

// ログインチェック
$user = getUserSession();

if (!$user) {
    // 404エラー
    header('HTTP/1.0 404 Not Found');
    exit;
}

$like_id = null;
if(isset($_POST['tweet_id'])) {
    $data = [
        'tweet_id' => $_POST['tweet_id'],
        'user_id' => $user['id'],
    ];
    
    // いいね！登録
    $like_id = createLike($data);
    $tweet = findTweet(2);

    if ($tweet){//　通知を登録
        $data_notification = [
            'received_user_id' => $tweet['user_id'],
            'sent_user_id' => $user['id'],
            'message' => 'いいね！されました。',
        ];
        createNotification($data_notification);
    }
    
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